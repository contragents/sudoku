<?php


namespace classes;


use BaseController as BC;
use PlayersController;

/**
 * @property PlayerCards[] $playersCards массив карт игроков (карты на руках, стек, банк 4 кучки)
 */
class GameStatusSkipbo extends GameStatus
{
    /** @var int Количество секунд, добавляемое к времени хода, если игрок смог потратить все 5 карт с руки */
    const TURN_PLUS_TIME_FOR_FILL_HAND = 60;

    /** @var DeskSkipbo|null */
    public ?Desk $desk = null;
    const HAND_CARD = 'handCard';
    const BANK_CARD = 'bankCard';
    const FLIPPED_CARD = 'flippedCard';
    const GOAL_CARD = 'goalCard';
    const COMMON_AREA = 'commonArea';
    const BANK_AREA = 'bankArea';
    const WIPE = 'wipe';
    const SHOW = 'show';

    private array $eventStack = []; // Стек событий с общими картами

    /** @var PlayerCards[] $playersCards массив карт игроков (карты на руках, стек, банк 4 кучки) */
    public array $playersCards = [];

    /** @var array<int, array<int, array>> $animationStacks стеки анимаций для каждого игрока */
    public array $animationStacks = [];

    private ?array $avatars = null;
    private ?array $nicknames = null;

    public function initializeAnimationStacks(): void
    {
        foreach (array_keys($this->users) as $numUser) {
            $this->animationStacks[$numUser] = [];
        }
    }

    /**
     * @param int $cardNumUp 1-12, 1000
     * @param false|int $cardNumDown false, 1-12, 1000, 1001-1012
     * @return bool
     */
    public static function checkCardOnCard(int $cardNumUp, $cardNumDown): bool
    {
        // Учитываем SKIPBO + номер карты для карты в commonArea
        if ($cardNumDown) {
            if ($cardNumUp === DeskSkipbo::SKIPBO_CARD && $cardNumDown < DeskSkipbo::SKIPBO_CARD) {
                return true;
            } else {
                if ($cardNumUp - ($cardNumDown % DeskSkipbo::SKIPBO_CARD) === 1) {
                    return true;
                }
            }
        } else {
            if ($cardNumUp === 1 || $cardNumUp === DeskSkipbo::SKIPBO_CARD) {
                return true;
            }
        }

        return false;
    }

    /*
     https://5-5.su/sudoku/players/info?common_id=294504&queryNumber=15&lang=RU&game_id=2428173&gameState=myTurn&yandex_auth

    [
  {
    "common_id": 294504,
    "you": true,
    "nickname": "Кемипо",
    "avatar_url": "https:\/\/5-5.su\/sudoku\/\/img\/avatar\/17\/listya_16360.jpg",
    "stats_url": "\/https:\/\/5-5.su\/sudoku\/players\/viewV2?common_id=294504",
    "is_balance_hidden": false,
    "balance": "0",
    "rating": 1683,
    "rating_position": 90,
    "games_played": 3
  },
  {
    "common_id": 21234,
    "you": false,
    "nickname": "хз",
    "avatar_url": "https:\/\/5-5.su\/sudoku\/\/img\/avatar\/22\/sova_21234.jpg",
    "stats_url": "\/https:\/\/5-5.su\/sudoku\/players\/viewV2?common_id=21234",
    "is_balance_hidden": false,
    "balance": "1,813",
    "rating": 1640,
    "rating_position": 118,
    "games_played": 8952
  }
]
    */
    public function playersInfo(): array
    {
        return [
            'avatars' => $this->avatars ?? $this->getAvatars(),
            'nicknames' => $this->nicknames ?? $this->getNicknames(),
        ];
    }

    private function getAvatars(): array
    {
        $playersInfo = PlayersController::infoAction();
        foreach($playersInfo as $playerNum => $playerInfo) {
            if(isset($playerInfo['nickname'])) $this->nicknames[$playerNum] = $playerInfo['nickname'];
            if(isset($playerInfo['avatar_url'])) $this->avatars[$playerNum] = $playerInfo['avatar_url'];
        }

        return $this->avatars;
    }

    private function getNicknames(): array
    {
        $this->getAvatars();

        return $this->nicknames;
    }

    /**
     * Возвращает открытые для текущего (чей запрос) игрока карты
     * @return array
     */
    public function openDesk(): array
    {
        $numUser = BC::$instance->Game->numUser;

        // Adding players' open goal cards & bank cards
        $res = array_map(
            fn($playerCards) => [
                'goal' => end($playerCards->goalStack),
                'goal_count' => count($playerCards->goalStack),
                'bank' => $playerCards->bank,
            ],
            $this->playersCards
        );

        // Add common cards
        $res['common_cards'] = $this->desk->desk;

        // Add cards on hand for current player
        $res['you_hand_cards'] = $this->playersCards[$numUser]->hand;

        // Add koloda counter
        $res['koloda_counter'] = count($this->desk->koloda);

        // Add and clear animation stack for current player
        $res['animation_stack'] = $this->animationStacks[$numUser];
        $this->animationStacks[$numUser] = [];

        return $res;
    }

    /**
     * Проверяет корректность присланной карты,
     * корректнсть ее перемещения,
     * двигает карты в соответствующих стопках
     * начисляет очки за goalCard
     * выдает новые 5 карт на руки, если они кончились в этом ходу
     * @param TurnSkipbo $turn
     * @return bool
     */
    public function validateTurn(TurnSkipbo $turn, ?int $numUser = null): bool
    {
        if ($numUser === null) {
            $numUser = BC::$instance->Game->numUser;
        }
        switch ($turn->entityName) {
            case self::HAND_CARD:
            {
                if ((int)$turn->entityValue !== $this->playersCards[$numUser]->hand[$turn->entityNum]) {
                    return false;
                }

                switch ($turn->newPositionName) {
                    case self::BANK_AREA:
                    {
                        // Добавляем карту в банк
                        $this->playersCards[$numUser]->bank[$turn->newPositionNum][] = $turn->entityValue;
                        // Убираем карту с руки игрока..
                        $this->delHandCard($turn->entityNum, $numUser);
                        // Дораздать карты до 5ти
                        $this->fillHand($numUser);

                        $this->recordAnimationInstruction(
                            $turn->entityName,
                            $numUser,
                            $turn->entityNum,
                            self::WIPE,
                            null,
                            $turn->entityValue
                        );
                        $this->recordAnimationInstruction(
                            $turn->entityName,
                            $numUser,
                            $turn->entityNum,
                            self::BANK_AREA,
                            $turn->newPositionNum,
                            $turn->entityValue
                        );


                        return true;
                    }

                    case self::COMMON_AREA:
                    {
                        if (self::checkCardOnCard($turn->entityValue, end($this->desk->desk[$turn->newPositionNum]))) {
                            // Добавлем карту на общую ячейку
                            $this->pushCardToCommonArea($turn->entityValue, $turn->newPositionNum);

                            // Убираем карту с руки игрока
                            $this->delHandCard($turn->entityNum, $numUser);

                            // Проверим, вдруг все карты с руки потрачены - нужно дораздать 5 карт и продолжить ход
                            if ($this->isHandEmpty($numUser)) {
                                $this->fillHand($numUser);

                                // Добавим время на ход
                                $this->turnBeginTime += self::TURN_PLUS_TIME_FOR_FILL_HAND;
                                $this->aquiringTimes[$this->turnNumber] = false;
                            }

                            $this->recordAnimationInstruction(
                                $turn->entityName,
                                $numUser,
                                $turn->entityNum,
                                self::WIPE,
                                null,
                                $turn->entityValue
                            );
                            $this->recordAnimationInstruction(
                                $turn->entityName,
                                $numUser,
                                $turn->entityNum,
                                self::COMMON_AREA,
                                $turn->newPositionNum,
                                $turn->entityValue
                            );


                            return true;
                        } else {
                            return false;
                        }
                    }
                }

                break;
            }

            case self::BANK_CARD:
            {
                // Проверяем присланную карту банка на значение на сервере
                if ((int)$turn->entityValue !== end($this->playersCards[$numUser]->bank[$turn->entityNum])) {
                    return false;
                }

                // Проверяем, куда положили карту с банка (валиден только вариант commonArea)
                switch ($turn->newPositionName) {
                    case self::COMMON_AREA:
                    {
                        if (self::checkCardOnCard($turn->entityValue, end($this->desk->desk[$turn->newPositionNum]))) {
                            // Добавлем карту на общую ячейку
                            $this->pushCardToCommonArea($turn->entityValue, $turn->newPositionNum);

                            // Убираем карту сверху из ячейки банка игрока
                            $this->delBankCard($turn->entityNum, $numUser);

                            $this->recordAnimationInstruction(
                                $turn->entityName,
                                $numUser,
                                $turn->entityNum,
                                self::WIPE,
                                null,
                                $turn->entityValue
                            );
                            $this->recordAnimationInstruction(
                                $turn->entityName,
                                $numUser,
                                $turn->entityNum,
                                self::COMMON_AREA,
                                $turn->newPositionNum,
                                $turn->entityValue
                            );


                            return true;
                        } else {
                            return false;
                        }
                    }
                }

                break;
            }

            case self::GOAL_CARD:
            {
                // Проверяем присланную карту goalCard на значение на сервере
                if ((int)$turn->entityValue !== end($this->playersCards[$numUser]->goalStack)) {
                    return false;
                }

                // Проверяем, куда положили goalCard (валиден только вариант commonArea)
                switch ($turn->newPositionName) {
                    case self::COMMON_AREA:
                    {
                        if (self::checkCardOnCard($turn->entityValue, end($this->desk->desk[$turn->newPositionNum]))) {
                            // Добавлем карту на общую ячейку
                            $this->pushCardToCommonArea($turn->entityValue, $turn->newPositionNum);

                            // Убираем карту сверху из колоды goalCard игрока
                            $this->delGoalCard($numUser);
                            $this->users[$numUser]->score++;
                            // todo добавить в лог, что игрок увеличил счет

                            $this->recordAnimationInstruction(
                                $turn->entityName,
                                $numUser,
                                null,
                                self::COMMON_AREA,
                                $turn->newPositionNum,
                                $turn->entityValue
                            );

                            $nextGoalCard = end($this->playersCards[$numUser]->goalStack);
                            if ($nextGoalCard !== false) {
                                // Показать следующую goal-карту
                                $this->recordAnimationInstruction(
                                    $turn->entityName,
                                    $numUser,
                                    null,
                                    self::SHOW,
                                    null,
                                    $nextGoalCard
                                );
                            } else {
                                // Удалить последнюю goal-карт
                                $this->recordAnimationInstruction(
                                    $turn->entityName,
                                    $numUser,
                                    null,
                                    self::WIPE,
                                    null,
                                    0
                                );
                            }

                            return true;
                        } else {
                            return false;
                        }
                    }
                }

                break;
            }

            default:
                return false;
        }

        return false;
    }

    private function recordAnimationInstruction(
        string $fromEntity,
        int $numUser,
        ?int $fromPosition,
        string $toEntity,
        ?int $toPosition,
        int $cardValue
    ): void {
        $from = [
            'entity' => $fromEntity,
            'player' => $numUser,
        ];
        if ($fromPosition !== null) {
            $from['position'] = $fromPosition;
        }

        $to = [
            'entity' => $toEntity,
        ];
        if ($toPosition !== null) {
            $to['position'] = $toPosition;
        }

        $instruction = [
            'from' => $from,
            'to' => $to,
            'cardValue' => $cardValue,
        ];

        foreach (array_keys($this->users) as $recipientUser) {
            if ($recipientUser === $numUser) {
                continue;
            }

            if (!isset($this->animationStacks[$recipientUser])) {
                $this->animationStacks[$recipientUser] = [];
            }

            $this->animationStacks[$recipientUser][] = $instruction;
        }
    }

    /**
     * Проверяет, что массив карт игрока состоит из одних false ([false, false, false, false, false])
     * @param int $numUser
     * @return bool
     */
    public function isHandEmpty(int $numUser): bool
    {
        return empty(array_filter($this->playersCards[$numUser]->hand));
    }

    public function delBankCard(mixed $entityNum, int $numUser)
    {
        array_pop($this->playersCards[$numUser]->bank[$entityNum]);
    }

    /**
     * Удаляем карту № $entityNum с руки у игрока $numUser
     * @param int $entityNum
     * @param int $numUser
     * @return void
     */
    public function delHandCard(int $entityNum, int $numUser): void
    {
        $this->playersCards[$numUser]->hand[$entityNum] = false;
    }

    public function delGoalCard(int $numUser)
    {
        array_pop($this->playersCards[$numUser]->goalStack);
    }

    public function fillHand($numUser): void
    {
        foreach ($this->playersCards[$numUser]->hand as $position => &$cardValue) {
            if (!$cardValue) {
                $newCard = current($this->desk->getCardsFromKoloda(1));
                if ($newCard) {
                    $cardValue = $newCard;

                    // Анимация новой розданной карты
                    $this->recordAnimationInstruction(
                        self::FLIPPED_CARD,
                        $numUser,
                        $position,
                        self::SHOW,
                        null,
                        0
                    );
                } else {
                    // В колоде нет карт - выходим
                    return;
                }
            }
        }
    }

    private function pushCardToCommonArea(int $cardValue, int $commonPositionNum): void
    {
        $this->desk->desk[$commonPositionNum][] =
            $cardValue === DeskSkipbo::SKIPBO_CARD
                ? (end($this->desk->desk[$commonPositionNum]) ?: 0) + 1 + DeskSkipbo::SKIPBO_CARD
                : $cardValue;

        // Проверяем, что последняя карта 12 - убираем кучку во временную колоду
        if (end($this->desk->desk[$commonPositionNum]) % DeskSkipbo::SKIPBO_CARD === 12) {
            $this->desk->pushCardsToTmpKoloda($this->desk->desk[$commonPositionNum]);
            $this->desk->desk[$commonPositionNum] = [];
        }
    }
}
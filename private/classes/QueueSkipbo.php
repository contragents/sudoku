<?php

namespace classes;

class QueueSkipbo extends Queue
{
    const MAX_PLAYERS = 4;
    protected static string $GAME_STATUS_CLASS = GameStatusSkipbo::class;
    const QUEUES = [
        'rating_waiters' => GameSkipbo::GAME_NAME . parent::QUEUES['rating_waiters'],
        '2players_waiters' => GameSkipbo::GAME_NAME . parent::QUEUES['2players_waiters'],
        '4players_waiters' => GameSkipbo::GAME_NAME . parent::QUEUES['4players_waiters'],
        'inviteplayers_waiters' => GameSkipbo::GAME_NAME . parent::QUEUES['inviteplayers_waiters'],
    ];

    const PREFS_KEY = GameSkipbo::GAME_NAME . parent::PREFS_KEY;

    const USER_QUEUE_STATUS_PREFIX = GameSkipbo::GAME_NAME . parent::USER_QUEUE_STATUS_PREFIX;

    protected function storeTo2Players(QueueUser $queueUser): array
    {
        return $this->storeTo4Players($queueUser);
    }

    protected function makeGame($queue, $maxNumUsers = 2, $wishRating = null): array
    {
        return parent::makeGame(4, self::MAX_PLAYERS, $wishRating);
    }

    protected function playerWaitTooLong(?string $queue = null): bool
    {
        return parent::playerWaitTooLong(self::QUEUES['4players_waiters']);
    }

}

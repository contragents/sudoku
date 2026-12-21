<?php
use classes\Steam;
use classes\T;
use BaseController as BC;
?>

var lang = '<?= T::$lang ?>';
bootbox.setLocale(convertLang2Bootbox());

var version = '<?= BC::$version ?>';

const SUPPORTED_LANGS = <?= T::getSupportedLangsForJS() ?>;

const BASE_URL = '<?= SkipboController::GAME_URL() ?>';

//<?php include(ROOT_DIR . '/js/common_functions/globalVarsCommon.js.php'); ?>

const SKIPBO = 1000;
const HAND_CARDS_NUM = 5;
const SKIPBO_CARDS = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, SKIPBO];

/** Маппинг фронтэнд-номеров игроков на позиции на поле */
var playersPositionsMap = {1: YOU, 2: 'Left', 3: 'Center', 4: 'Right'};
/** Маппинг северных номеров игроков на фронтэнд */
var server2FrontPlayersMap = {};
/** Маппинг фронт-номеров игроков на бекэнд */
var front2ServerPlayersMap = {};

playerScores = initPlayerScores();

var coordinates = {}; // Координаты объектов в текущей партии

var turnSubmitObject = {
    isProcessing: false,
    isSentToServer: false,
    isResponseReceived: false,
    isResponseOK: false,
    cardMoveParams: {
        entity: '', // type of card - handCard
        entity_num: '', // card position - 1
        entity_value: '', // card value
        new_position: '', // new position type - commonArea
        new_position_num: '', // new card position - 2
    },
    oldX: false,
    oldY: false,
    gameObject: false,
};

if (windowInnerWidth > windowInnerHeight) {
    screenOrient = HOR;

    var gameWidth = standardHorizontalWidth;
    var gameHeight = 9 / 16 * gameWidth; // standardHorizontalHeight;
    var topHeight = gameHeight * TOP_PERCENT;
    var buttonHeight = topHeight;
    var cardWidth = buttonWidth / 2; // Ширина карты (полного размера)
    /** @var cardSideFactor Соотношение сторон карты Высота / Ширина */
    var cardSideFactor = 1.5;
    var cardStep = cardWidth / 10; // Расстояние между картами
    var smallCardWidth = cardWidth / 2; // Малая карта
    var mediumCardWidth = cardWidth * 2 / 3; // Средняя карта

    var knopkiLeftWidth = gameWidth / 2; // 4 top-left buttons width
    var knopkiRightWidth = gameWidth / 3; // 3 top-right buttons width
    var centerPlayerBackplateCenterX = gameWidth / 2;
    var centerPlayerBackplateCenterY = gameHeight / 4 + 6 * cardStep;
    var sidePlayerBackplateCenterY = centerPlayerBackplateCenterY;
    var playerBackplateWidth = gameWidth / 3 * 0.9;
    var kolodaCardsBlockWidth = 6 * cardWidth + 10 * cardStep;// gameWidth * 2 / 3; // Ширина центрального блока - Колода, 4 карты, активная карта Игрока
    var kolodaCardsBlockCenterX = gameWidth / 2;
    var kolodaCardsBlockX = kolodaCardsBlockCenterX - kolodaCardsBlockWidth / 2; // Х-координата центрального блока
    var kolodaCardsBlockY = gameHeight / 2;
    var kolodaCardsBlockHeight = gameHeight / 4; // Высота центрального блока
    var timerXCenter = kolodaCardsBlockX / 2; // Центр X блока таймера
    var timerYCenter = kolodaCardsBlockY + kolodaCardsBlockHeight / 2; // Центр Y блока таймера
    var bankGoalBlockXCenter = gameWidth - kolodaCardsBlockX / 2;
    var bankGoalBlockYCenter = timerYCenter;
    var youBlockXCenter = buttonWidth / 2 + cardStep;
    var youBlockYCenter = gameHeight - kolodaCardsBlockHeight - cardStep * 6;
    var cardCommonBlockYCenter = kolodaCardsBlockY + kolodaCardsBlockHeight / 2 + kolodaCardsBlockHeight / 6;
    var card1CommonBlockXCenter = kolodaCardsBlockCenterX - cardStep / 2 - cardWidth - cardStep - cardWidth / 2;
    var handCard1CenterX = cardWidth / 2 + cardStep;
    var handCardCenterY = gameHeight - gameHeight / 8;
    var bankCard4CenterX = gameWidth - cardWidth / 2 - cardStep;
    var bankCardCenterY = handCardCenterY;

    var fishkiHeight = gameHeight * FISHKI_PERCENT;
    var botHeight = gameHeight * BOTTOM_PERCENT;
    var topXY = {x: 0, y: 0};
    var fishkiXY = {x: 0, y: topHeight};
    var botXY = {x: 0, y: topHeight + fishkiHeight};

    var lotokX = fishkiXY.x + 30 * 2;
    var lotokY = fishkiXY.y + 20 * 2;
    var lotokCellStep = 40 * 2;
    var lotokCellStepY = lotokCellStep;
} else {
    screenOrient = VERT;

    if (isYandexAppGlobal()) {
        propKoef = window.outerHeight / window.outerWidth;
    } else if (isIOSDevice()) {
        propKoef = window.innerHeight / window.innerWidth;
    } else {
        const outerHeight = (window.screen.availHeight - window.outerHeight) / 2 + window.outerHeight;
        propKoef = outerHeight / window.outerWidth;

        propKoef = window.innerHeight / window.innerWidth;
    }
    var gameHeight = standardVerticalHeight;
    var gameWidth = 9 / 16 * gameHeight;

    var topHeight = gameHeight * TOP_PERCENT;
    var buttonHeight = topHeight;
    /** Ширина карты (полного размера) */
    var cardWidth = buttonWidth / 2;
    /** Соотношение сторон карты Высота / Ширина */
    var cardSideFactor = 1.5;
    var cardStep = cardWidth / 10; // Расстояние между картами
    var smallCardWidth = cardWidth / 2 / 1.35; // Малая карта
    var mediumCardWidth = cardWidth * 2 / 3 / 1.35; // Средняя карта

    var knopkiLeftWidth = gameWidth; // 4 top-left buttons width
    var knopkiRightWidth = gameWidth; // 3 top-right buttons width
    var centerPlayerBackplateCenterX = gameWidth / 2;
    var centerPlayerBackplateCenterY = gameHeight / 4 + 6 * cardStep;
    var playerBackplateWidth = gameWidth / 2 * 0.9;
    var sidePlayerBackplateCenterY = centerPlayerBackplateCenterY + playerBackplateWidth / cardSideFactor + cardStep;
    /** Ширина центрального блока - Колода, 4 карты, активная карта Игрока */
    var kolodaCardsBlockWidth = 6 * cardWidth + 10 * cardStep;
    var kolodaCardsBlockCenterX = gameWidth / 2;
    var kolodaCardsBlockX = kolodaCardsBlockCenterX - kolodaCardsBlockWidth / 2; // Х-координата центрального блока
    var kolodaCardsBlockY = gameHeight / 2;
    /** Высота центрального блока */
    var kolodaCardsBlockHeight = gameHeight / 4;

    /** Центр X блока таймера */
    var timerXCenter = (centerPlayerBackplateCenterX - playerBackplateWidth / 2) / 2;
    /** Центр Y блока таймера */
    var timerYCenter = centerPlayerBackplateCenterY;


    var bankGoalBlockXCenter = gameWidth - playerBackplateWidth / 2 / 2;
    var bankGoalBlockYCenter = timerYCenter;
    var youBlockXCenter = buttonWidth / 2 + cardStep;
    var youBlockYCenter = gameHeight - kolodaCardsBlockHeight - cardStep * 6;
    var cardCommonBlockYCenter = kolodaCardsBlockY + kolodaCardsBlockHeight / 2 + kolodaCardsBlockHeight / 6;
    var card1CommonBlockXCenter = kolodaCardsBlockCenterX - cardStep / 2 - cardWidth - cardStep - cardWidth / 2;
    var handCard1CenterX = cardWidth / 2 + cardStep;
    var handCardCenterY = gameHeight - gameHeight / 8;
    var bankCard4CenterX = gameWidth - cardWidth / 2 - cardStep;
    var bankCardCenterY = handCardCenterY;

    var fishkiHeight = gameHeight * FISHKI_PERCENT;
    var botHeight = gameHeight * BOTTOM_PERCENT;
    var topXY = {x: 0, y: 0};
    var fishkiXY = {x: 0, y: topHeight};
    var botXY = {x: 0, y: topHeight + fishkiHeight};

    var lotokX = fishkiXY.x + 30 * 2;
    var lotokY = fishkiXY.y + 20 * 2;
    var lotokCellStep = 40 * 2;
    var lotokCellStepY = lotokCellStep;
}

var lotokCapacityX = 9;
var lotokCapacityY = 1;

//<?php include('globals/tgGlobalFunction.js')?>
//<?php include('globals/buttonSettingsGlobal.js.php')?>
//<?php include('globals/gameStates_1.js.php')?>
//<?php if (!Steam::isSteamApp()) {
    include(ROOT_DIR . '/js/common_functions/wav.js');
}?>

/** Настройки размеров цифр таймера */
digitHeight = () => screenOrient === HOR
    ? buttonHeight * 0.5 / (buttonHeightKoef < 1 ? 0.5 : 1)
    : buttonHeight * 0.5 / (buttonHeightKoef < 1 ? 0.5 : 1) / 2;
digitWidth = () => screenOrient === HOR
    ? buttonHeight * 0.23 * 0.5 / (buttonHeightKoef < 1 ? 0.5 : 1)
    : buttonHeight * 0.23 * 0.5 / (buttonHeightKoef < 1 ? 0.5 : 1);
timerDigitHeight = () => screenOrient === HOR
    ? buttonHeight * 0.5 / (buttonHeightKoef < 1 ? 0.8 : 1)
    : buttonHeight * 0.5 / (buttonHeightKoef < 1 ? 0.8 : 1) / 2;
timerDigitWidth = () => screenOrient === HOR
    ? buttonHeight * 0.4 * 0.5 / (buttonHeightKoef < 1 ? 0.8 : 1)
    : buttonHeight * 0.4 * 0.5 / (buttonHeightKoef < 1 ? 0.8 : 1) / 2;
dvoetochWidth = () => screenOrient === HOR
    ? buttonHeight * 0.15 * 0.5 / (buttonHeightKoef < 1 ? 0.8 : 1)
    : buttonHeight * 0.15 * 0.5 / (buttonHeightKoef < 1 ? 0.8 : 1) / 2;


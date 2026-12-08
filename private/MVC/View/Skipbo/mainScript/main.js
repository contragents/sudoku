//
//<?php include(ROOT_DIR . '/js/common_functions/tg.js')?>

var UIScene = new Phaser.Class({
   
    Extends: Phaser.Scene,

    initialize:
    //<?php include(ROOT_DIR . '/js/common_functions/initializeFunction.js')?>
    ,

    preload: 
    //<?php include(ROOT_DIR . '/js/common_functions/preloadFunctionCommon.js.php')?>
    ,

    create: 
    //<?php include('createFunction.js.php')?>
    ,
    
    update : 
    //<?php include('updateFunction.js')?>
});

//<?php include('globalVars.js.php')?>

//<?php include(ROOT_DIR . '/js/common_functions/config.js')?>

//<?php include('globalFunctions.js.php')?>

/*
(function () {
    const origSvg = Phaser.Loader.LoaderPlugin.prototype.svg;
    Phaser.Loader.LoaderPlugin.prototype.svg = function (key, url, svgConfig, xhrSettings) {
        if (!svgConfig) {
            svgConfig = { scale: 1 };
        }
        return origSvg.call(this, key, url, svgConfig, xhrSettings);
    };
})();
*/

// Патч Phaser для svg без размеров
config.type = Phaser.CANVAS;
var game = new Phaser.Game(config);

document.body.style.backgroundImage = screenOrient === HOR ? "url('img/back_gorizont_SB_v8.svg')" : "url('img/back2.svg')";
document.body.style.backgroundSize = 'cover';
document.body.style.backgroundPosition = 'center';
document.body.style.backgroundOrigin = 'border-box';

//CLUB-421
document.addEventListener('contextmenu', event => event.preventDefault());
document.addEventListener('dragstart', event => {
    if (event.target.tagName === 'IMG') event.preventDefault();
});

//SUD-42
document.ondragstart = noselect;
// запрет на перетаскивание
document.onselectstart = noselect;
// запрет на выделение элементов страницы
document.oncontextmenu = noselect;
// запрет на выведение контекстного меню
function noselect() {return false;}

//<?php include(ROOT_DIR . '/js/common_functions/ysdk_4.js.php')?>

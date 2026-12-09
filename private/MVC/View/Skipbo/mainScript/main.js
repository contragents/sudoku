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

// Патч Phaser для svg без размеров
// Вставить строго ПОСЛЕ подключения phaser.min.js, но ДО new Phaser.Game(config)
(function () {
    const origAddImage = Phaser.Textures.TextureManager.prototype.addImage;
    Phaser.Textures.TextureManager.prototype.addImage = function (key, source, dataSource) {
        if (source && source.tagName === 'IMG' && source.src && (source.src.includes('svg') || source.src.startsWith('blob:'))) {
            const w = source.naturalWidth || source.width || 300;
            const h = source.naturalHeight || source.height || 300;
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(source, 0, 0, w, h);
            return this.addCanvas(key, canvas);
        }
        return origAddImage.call(this, key, source, dataSource);
    };
})();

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

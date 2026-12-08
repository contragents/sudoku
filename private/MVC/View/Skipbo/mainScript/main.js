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
(function () {
    Phaser.Loader.LoaderPlugin.prototype.svg = function (key, url, svgConfig) {
        fetch(url)
            .then(r => r.text())
            .then(svgText => {
                const doc = new DOMParser().parseFromString(svgText, 'image/svg+xml');
                const svgEl = doc.documentElement;
                const vb = (svgEl.getAttribute('viewBox') || '').split(/[\s,]+/).map(Number);
                const w = (svgConfig && svgConfig.width) || parseFloat(svgEl.getAttribute('width')) || vb[2] || 300;
                const h = (svgConfig && svgConfig.height) || parseFloat(svgEl.getAttribute('height')) || vb[3] || 300;

                svgEl.setAttribute('width', w);
                svgEl.setAttribute('height', h);

                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    if (this.textureManager.exists(key)) {
                        this.textureManager.remove(key);
                    }
                    this.textureManager.addCanvas(key, canvas);
                };
                img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(svgEl));
            });
        return this;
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

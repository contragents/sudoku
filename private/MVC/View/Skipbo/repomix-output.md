This file is a merged representation of a subset of the codebase, containing specifically included files and files not matching ignore patterns, combined into a single document by Repomix.
The content has been processed where line numbers have been added, content has been compressed (code blocks are separated by ⋮---- delimiter).

# File Summary

## Purpose
This file contains a packed representation of a subset of the repository's contents that is considered the most important context.
It is designed to be easily consumable by AI systems for analysis, code review,
or other automated processes.

## File Format
The content is organized as follows:
1. This summary section
2. Repository information
3. Directory structure
4. Repository files (if enabled)
5. Multiple file entries, each consisting of:
  a. A header with the file path (## File: path/to/file)
  b. The full contents of the file in a code block

## Usage Guidelines
- This file should be treated as read-only. Any changes should be made to the
  original repository files, not this packed version.
- When processing this file, use the file path to distinguish
  between different files in the repository.
- Be aware that this file may contain sensitive information. Handle it with
  the same level of security as you would the original repository.

## Notes
- Some files may have been excluded based on .gitignore rules and Repomix's configuration
- Binary files are not included in this packed representation. Please refer to the Repository Structure section for a complete list of file paths, including binary files
- Only files matching these patterns are included: **/*.php, **/*.js
- Files matching these patterns are excluded: .env, repomix.config.json
- Files matching patterns in .gitignore are excluded
- Files matching default ignore patterns are excluded
- Line numbers have been added to the beginning of each line
- Content has been compressed - code blocks are separated by ⋮---- delimiter
- Files are sorted by Git change count (files with more changes are at the bottom)

# Directory Structure
```
mainScript/
  create/
    fishkaDragEvents.js.php
    newGameButtonEvents.js
    submitButtonEvents.js
  globals/
    buttonGlobalFunctions_2.js.php
    buttonSettingsGlobal.js.php
    dragCards.js.php
    gameStates_1.js.php
    getFishkaGlobalFunction.js
    initCellsGlobalFunction.js
    parseDeskGlobalFunction.js.php
    tgGlobalFunction.js
    verstkaFunctions.js.php
  createFunction.js.php
  globalFunctions.js.php
  globalVars.js.php
  main.js
  updateFunction.js
```

# Files

## File: mainScript/create/fishkaDragEvents.js.php
```php
use classes\GameStatusSkipbo;
use classes\TurnSkipbo;
```

## File: mainScript/create/newGameButtonEvents.js
```javascript
/*<?php
preg_match('/((release|yandex|dev)(\d\.\d\.\d\.\d))/',__DIR__,$matches);
$dir=$matches[1];
//Определяем каталог версии разработки
?>
*/
```

## File: mainScript/create/submitButtonEvents.js
```javascript
/*
<?php
preg_match('/((release|yandex|dev)(\d\.\d\.\d\.\d))/',__DIR__,$matches);
$dir=$matches[1];
//Определяем каталог версии разработки
?>
*/
```

## File: mainScript/globals/buttonGlobalFunctions_2.js.php
```php
use classes\T;
```

## File: mainScript/globals/buttonSettingsGlobal.js.php
```php
use classes\T;
```

## File: mainScript/globals/dragCards.js.php
```php

```

## File: mainScript/globals/gameStates_1.js.php
```php
use classes\Cookie;
use classes\Game;
use classes\GameStatusSkipbo;
use classes\T;
use classes\TurnSkipbo;
```

## File: mainScript/globals/getFishkaGlobalFunction.js
```javascript
//
// Sudoku special function
function getFishkaGlobal(numLetter, X, Y, _this, draggable = true, color = 'black')
```

## File: mainScript/globals/initCellsGlobalFunction.js
```javascript
//
function initCellsGlobal()
```

## File: mainScript/globals/parseDeskGlobalFunction.js.php
```php

```

## File: mainScript/globals/tgGlobalFunction.js
```javascript
function shareTgGlobal()
```

## File: mainScript/globals/verstkaFunctions.js.php
```php
use classes\T;
```

## File: mainScript/createFunction.js.php
```php
use classes\Cache;use classes\Config;
```

## File: mainScript/globalFunctions.js.php
```php
use classes\T;
⋮----
//<?php include('globals/buttonGlobalFunctions_2.js.php')?>
⋮----
//<?php include('globals/verstkaFunctions.js.php') ?>
⋮----
//<?php include(ROOT_DIR . '/js/common_functions/ajaxGetGlobalFunction.js.php')?>
//<?php include('globals/parseDeskGlobalFunction.js.php')?>
//<?php include('globals/initCellsGlobalFunction.js')?>
//<?php include('globals/dragCards.js.php')?>
//<?php include(ROOT_DIR . '/js/common_functions/bootBoxIsOpenedGlobalFunction.js.php')?>
//<?php include(ROOT_DIR . '/js/common_functions/gadgetTypeFunctions.js.php')?>
```

## File: mainScript/globalVars.js.php
```php
use classes\Steam;
use classes\T;
use BaseController as BC;
```

## File: mainScript/main.js
```javascript
//
//<?php include(ROOT_DIR . '/js/common_functions/tg.js')?>
⋮----
//<?php include(ROOT_DIR . '/js/common_functions/initializeFunction.js')?>
⋮----
//<?php include(ROOT_DIR . '/js/common_functions/preloadFunctionCommon.js.php')?>
⋮----
//<?php include('createFunction.js.php')?>
⋮----
//<?php include('updateFunction.js')?>
⋮----
//<?php include('globalVars.js.php')?>
⋮----
//<?php include(ROOT_DIR . '/js/common_functions/config.js')?>
⋮----
//<?php include('globalFunctions.js.php')?>
⋮----
//CLUB-421
⋮----
//SUD-42
⋮----
// запрет на перетаскивание
⋮----
// запрет на выделение элементов страницы
⋮----
// запрет на выведение контекстного меню
function noselect()
⋮----
//<?php include(ROOT_DIR . '/js/common_functions/ysdk_4.js.php')?>
```

## File: mainScript/updateFunction.js
```javascript
//
⋮----
// noNetworkImg.visible = false;
```

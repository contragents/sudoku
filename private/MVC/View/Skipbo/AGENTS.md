# AGENTS

This repository expects concise, maintainable work from all autonomous agents. Before making design or code changes, read the project model rules:

Текущая папка - фронтэнд игры Skipbo. Все ссылки указываются относительно данной папки. Корень проекта (общий для нескольких игр) находится на 4 уровня выше - cd ../../../..
- Как собирается js-файл для фронтэнда: 
- mainScript/main.js - основной файл, в котором происходит подключение дополнительных файлов через //include - php-инструкцию. Все статические файлы .js парсятся php-интерпретатором и php инструкции в них выполняются в момент генерации .js-файла для отдачи в браузер конкретному пользователю 
- подключаются как общие .js(или .js.php)-файлы, так и специфические для данной игры
- общие *.js (*.js.php)-файлы подключаются из папки ROOT_DIR . '/js/common_functions/' в корне проекта
## КРИТИЧЕСКОЕ ТРЕБОВАНИЕ: Инициализация контекста
> [!IMPORTANT]
> ПЕРЕД выполнением любой новой задачи, рефакторингом, написанием тестов или анализом кода, вы ОБЯЗАНЫ выполнить следующие шаги:

1. **Полное чтение конспекта:** Прочитать файл структуры и сигнатур `repomix-output.md` в текущей папке.

- Keep communication brief, factual, and task-focused.
- Prefer correctness and maintainability over shortcuts.
- If requirements are ambiguous, ask for clarification before large implementation work.

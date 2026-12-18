//
function moveCardToCommonArea(gameObject, position) {
    let cardObject = gameObject.entity;
    let nextCardValue =
        (cards['commonCard' + position].svgObject && 'cardValue' in cards['commonCard' + position].svgObject)
            ? (cards['commonCard' + position].svgObject.cardValue % SKIPBO) + 1
            : 1;
    nextCardValue += (gameObject.cardValue === SKIPBO ? SKIPBO : 0); // Признак SKIPBO

    if (isBankCard(gameObject)) {
        cards[cardObject].svgObject.pop();
    } else if (isHandCard(gameObject)) {
        cards[cardObject].svgObject = false;
    } else if (isGoalCard(gameObject)) {
        cards.goalCard.svgObject = false;
    }

    gameObject.entity = 'commonCard' + position;
    if (cards['commonCard' + position].svgObject) {
        cards['commonCard' + position].svgObject.setVisible(false).destroy();
        cards['commonCard' + position].svgObject = false;
    }

    if (nextCardValue < 12 || (nextCardValue > SKIPBO && nextCardValue < (SKIPBO + 12))) {

        // Need to replace card image if it was SKIPBO
        if(gameObject.cardValue === SKIPBO) {
            let gameObjectNew = getSVGCardBlockGlobal(
                gameObject.x,
                gameObject.y,
                cards[cardObject],
                cardObject,
                faserObject,
                false,
                {entity: cardObject, cardValue: nextCardValue},
                false, // Not draggable
                getCardImgName(nextCardValue)
            );

            gameObject.disableInteractive().setVisible(false).destroy();
            gameObject = gameObjectNew;
        }

        cards['commonCard' + position].svgObject = gameObject;
        cards['commonCard' + position].svgObject.cardValue = nextCardValue;
        moveCardToPosition(gameObject, coordinates['commonArea' + position]);
        gameObject.disableInteractive();
    } else {
        gameObject.visible = false;
        gameObject.disableInteractive().setVisible(false).destroy();
    }
}

function moveCardToBank(gameObject, position) {
    let handCardObject = gameObject.entity;
    gameObject.entity = 'bankCard' + position;

    moveCardToPosition(gameObject, coordinates.you['bankCard' + position]);

    cards['bankCard' + position].svgObject.push(gameObject);
    // todo перерисовать bankCard position

    cards[handCardObject].svgObject = false;
}

function switchOffFrames() {
    for (let i = 1; i <= 4; i++) {
        if (cards['activeFrameCommon' + i].svgObject) {
            cards['activeFrameCommon' + i].svgObject.visible = false;
        }
        if (cards['activeFrameYouBank' + i].svgObject) {
            cards['activeFrameYouBank' + i].svgObject.visible = false;
        }
    }
}

function switchOnYouBankFrames(frameNums = [1, 2, 3, 4]) {
    for (let i in frameNums) {
        if (cards['activeFrameYouBank' + frameNums[i]].svgObject) {
            cards['activeFrameYouBank' + frameNums[i]].svgObject.visible = true;
            faserObject.children.bringToTop(cards['activeFrameYouBank' + frameNums[i]].svgObject);
            cards['activeFrameYouBank' + frameNums[i]].svgObject.depth = 100;
        }
    }
}

function switchOnCommonFrames(frameNums = [1, 2, 3, 4]) {
    for (let i in frameNums) {
        if (cards['activeFrameCommon' + frameNums[i]].svgObject) {
            cards['activeFrameCommon' + frameNums[i]].svgObject.visible = true;
            faserObject.children.bringToTop(cards['activeFrameCommon' + frameNums[i]].svgObject);
            cards['activeFrameCommon' + frameNums[i]].svgObject.depth = 100;
        }
    }
}

function getAvailableBankPlaces(gameObject) {
    let res = [];

    if (isHandCard(gameObject)) {
        res = [1, 2, 3, 4];
    }

    return res;
}

function getAvailableCommonPlaces(cardNum) {
    let res = [];

    for (let i = 1; i <= 4; i++) {
        let currentCard = cards['commonCard' + i].svgObject;

        // Учитываем SKIPBO + номер карты для карты в commonArea
        if (currentCard) {
            if (cardNum === SKIPBO && currentCard.cardValue < SKIPBO) {
                res.push(i);
            } else if (cardNum - (currentCard.cardValue % SKIPBO) === 1) {
                res.push(i);
            }
        } else if (cardNum === 1 || cardNum === SKIPBO) {
            res.push(i);
        }
    }

    return res;
}

function choosePlaceInCommonCardsArea(x, y) {
    let minQuad = 100000;
    let position = false;

    for (let i = 1; i <= 4; i++) {
        let quad = (x - coordinates['commonArea' + i].x) ** 2 + (y - coordinates['commonArea' + i].y) ** 2;
        if (quad < minQuad) {
            minQuad = quad;
            position = i;
        }
    }

    return position;
}

function choosePlaceInYouBankArea(x, y) {
    let minQuad = 100000;
    let position = false;

    for (let i = 1; i <= 4; i++) {
        let quad = (x - coordinates.you['bankCard' + i].x) ** 2 + (y - coordinates.you['bankCard' + i].y) ** 2;
        if (quad < minQuad) {
            minQuad = quad;
            position = i;
        }
    }

    return position;
}

function isDragPointInCommonCardsArea(x, y) {
    if (x >= (coordinates.commonArea1.x - cardWidth / 2) && x <= (coordinates.commonArea4.x + cardWidth / 2)) {
        if (y >= (coordinates.commonArea1.y - cardWidth / 2 * cardSideFactor) && y <= (coordinates.commonArea1.y + cardWidth / 2 * cardSideFactor)) {
            return true
        }
    }

    return false;
}

function isDragPointInYouBankArea(x, y) {
    if (x >= (coordinates.you.bankCard1.x - cardWidth / 2) && x <= (coordinates.you.bankCard4.x + cardWidth / 2)) {
        if (y >= (coordinates.you.bankCard1.y - cardWidth / 2 * cardSideFactor) && y <= (coordinates.you.bankCard1.y + cardWidth / 2 * cardSideFactor)) {
            return true
        }
    }

    return false;
}

function isGoalCard(gameObject) {
    return gameObject.entity.indexOf('goalCard') === 0;
}

function isBankCard(gameObject) {
    return gameObject.entity.indexOf('bankCard') === 0;
}

function isHandCard(gameObject) {
    return gameObject.entity.indexOf('handCard') === 0;
}

function moveCardToPosition(gameObject, coordinates = {x: 0, y: 0}) {
    gameObject.x = coordinates.x;
    gameObject.y = coordinates.y;
}

const OPPONENT_CARD_ANIMATION_DURATION = 500;
const opponentAnimationObjects = [];
const opponentAnimationEntities = [];

function getOpponentAnimationNumber(value, name) {
    const number = Number(value);

    if (!Number.isInteger(number) || number < 1) {
        throw new TypeError(name + ' must be a positive integer');
    }

    return number;
}

function getOpponentAnimationFrontPlayer(serverPlayer) {
    const serverPlayerNumber = Number(serverPlayer);
    if (!Number.isInteger(serverPlayerNumber) || serverPlayerNumber < 0) {
        throw new TypeError('from.player must be a non-negative integer');
    }

    if (serverPlayerNumber in server2FrontPlayersMap) {
        return getOpponentAnimationNumber(server2FrontPlayersMap[serverPlayerNumber], 'mapped player');
    }

    throw new RangeError('Unknown server player: ' + serverPlayerNumber);
}

function getOpponentAnimationSource(instruction) {
    if (!instruction.from || typeof instruction.from !== 'object') {
        throw new TypeError('instruction.from must be an object');
    }

    const player = getOpponentAnimationFrontPlayer(instruction.from.player);
    if (!(player in coordinates)) {
        throw new RangeError('Unknown player: ' + instruction.from.player);
    }

    const playerCoordinates = coordinates[player];
    switch (instruction.from.entity) {
        case 'flippedCard':
        case 'handCard': {
            const position = getOpponentAnimationNumber(instruction.from.position, 'from.position');
            if (!(('handCard' + position) in playerCoordinates)) {
                throw new RangeError('Unknown hand card position: ' + position);
            }

            return {
                coordinates: playerCoordinates['handCard' + position],
                width: smallCardWidth,
            };
        }
        case 'bankCard': {
            const position = getOpponentAnimationNumber(instruction.from.position, 'from.position');
            if (!(('bankCard' + position) in playerCoordinates)) {
                throw new RangeError('Unknown bank card position: ' + position);
            }

            return {
                coordinates: playerCoordinates['bankCard' + position],
                width: mediumCardWidth,
            };
        }
        case 'goalCard':
            if (!('goalCard' in playerCoordinates)) {
                throw new RangeError('Goal card coordinates are unavailable');
            }

            return {
                coordinates: playerCoordinates.goalCard,
                width: mediumCardWidth,
            };
        default:
            throw new TypeError('Unsupported animation source: ' + instruction.from.entity);
    }
}

function getOpponentAnimationDestination(instruction) {
    if (!instruction.to || typeof instruction.to !== 'object') {
        throw new TypeError('instruction.to must be an object');
    }

    if (instruction.to.entity === 'commonArea') {
        const position = getOpponentAnimationNumber(instruction.to.position, 'to.position');
        if (!('commonArea' + position in coordinates)) {
            throw new RangeError('Unknown common area position: ' + position);
        }

        return coordinates['commonArea' + position];
    }

    if (instruction.to.entity === 'bankArea') {
        const position = getOpponentAnimationNumber(instruction.to.position, 'to.position');
        const player = getOpponentAnimationFrontPlayer(instruction.from.player);
        if (!(player in coordinates) || !(('bankCard' + position) in coordinates[player])) {
            throw new RangeError('Unknown bank area position: ' + position);
        }

        return coordinates[player]['bankCard' + position];
    }

    throw new TypeError('Unsupported animation destination: ' + instruction.to.entity);
}

function createOpponentAnimationCard(textureName, sourceCoordinates, width) {
    const image = faserObject.add.image(0, 0, textureName);
    image.setDisplaySize(width, width * cardSideFactor);

    const card = faserObject.add.container(sourceCoordinates.x, sourceCoordinates.y, [image]);
    card.setSize(width, width * cardSideFactor);
    card.setDepth(1000);
    faserObject.children.bringToTop(card);
    opponentAnimationObjects.push(card);

    return card;
}

function animateOpponentCardPosition(card, destination, destinationWidth) {
    const sourceWidth = card.list[0].displayWidth;
    const targetScale = destinationWidth / sourceWidth;

    return new Promise((resolve) => {
        faserObject.tweens.add({
            targets: card,
            x: destination.x,
            y: destination.y,
            scaleX: targetScale,
            scaleY: targetScale,
            duration: OPPONENT_CARD_ANIMATION_DURATION,
            ease: 'Sine.easeInOut',
            onComplete: resolve,
        });
    });
}

function animateOpponentCardScale(card, scaleX) {
    return new Promise((resolve) => {
        faserObject.tweens.add({
            targets: card,
            scaleX,
            duration: OPPONENT_CARD_ANIMATION_DURATION / 2,
            ease: 'Sine.easeInOut',
            onComplete: resolve,
        });
    });
}

async function animateOpponentGoalShow(instruction, source) {
    const card = createOpponentAnimationCard('card_back', source.coordinates, source.width);

    await animateOpponentCardScale(card, 0);
    card.list[0].setTexture(getCardImgName(instruction.cardValue));
    await animateOpponentCardScale(card, 1);
}

function animateOpponentFlippedCard(instruction) {
    if (!instruction.from || typeof instruction.from !== 'object') {
        throw new TypeError('instruction.from must be an object');
    }

    const player = getOpponentAnimationFrontPlayer(instruction.from.player);
    const position = getOpponentAnimationNumber(instruction.from.position, 'from.position');
    const entityName = 'handCardPlayer' + player + 'Pos' + position;

    if (!(player in coordinates) || !(('handCard' + position) in coordinates[player])) {
        throw new RangeError('Unknown flipped card position: ' + position);
    }

    if (entities[entityName] && entities[entityName].svgObject) {
        entities[entityName].svgObject.setVisible(false).destroy();
    }

    getContainerFromSVG(
        coordinates[player]['handCard' + position].x,
        coordinates[player]['handCard' + position].y,
        entityName
    );

    // todo сделать отрисовку карт на руке рубашкой вверх при обновлении состояния стола - тогда удалять карты на руке после анимации
    // Не удалять новые карты на руке - они не отрисовываются при обновлении стола
    // opponentAnimationEntities.push(entityName);
}

function wipeOpponentCard(instruction) {
    if (!instruction.from || typeof instruction.from !== 'object') {
        throw new TypeError('instruction.from must be an object');
    }

    const player = getOpponentAnimationFrontPlayer(instruction.from.player);

    switch (instruction.from.entity) {
        case 'handCard': {
            const position = getOpponentAnimationNumber(instruction.from.position, 'from.position');
            const entityName = 'handCardPlayer' + player + 'Pos' + position;

            if (entities[entityName] && entities[entityName].svgObject) {
                entities[entityName].svgObject.setVisible(false).destroy();
                entities[entityName].svgObject = false;
            }
            return;
        }
        case 'bankCard': {
            const position = getOpponentAnimationNumber(instruction.from.position, 'from.position');
            const cardName = 'bankCard' + position + 'Player' + player;

            if (cards[cardName] && Array.isArray(cards[cardName].svgObject) && cards[cardName].svgObject.length) {
                cards[cardName].svgObject.pop().setVisible(false).destroy();
            }
            return;
        }
        case 'goalCard': {
            const cardName = 'goalCardPlayer' + player;

            if (cards[cardName] && cards[cardName].svgObject) {
                cards[cardName].svgObject.setVisible(false).destroy();
                cards[cardName].svgObject = false;
            }
            return;
        }
        default:
            throw new TypeError('Unsupported wipe source: ' + instruction.from.entity);
    }
}

async function animateOpponentCard(instruction) {
    if (!instruction || typeof instruction !== 'object') {
        throw new TypeError('animation instruction must be an object');
    }

    if (!('cardValue' in instruction) || !Number.isFinite(Number(instruction.cardValue))) {
        throw new TypeError('instruction.cardValue must be a number');
    }

    if (!instruction.to || typeof instruction.to !== 'object') {
        throw new TypeError('instruction.to must be an object');
    }

    if (instruction.to.entity === 'wipe') {
        wipeOpponentCard(instruction);
        return;
    }

    const source = getOpponentAnimationSource(instruction);

    if (instruction.to.entity === 'show') {
        if (instruction.from.entity === 'goalCard') {
            await animateOpponentGoalShow(instruction, source);
            return;
        }

        if (instruction.from.entity === 'flippedCard') {
            animateOpponentFlippedCard(instruction);
            return;
        }

        throw new TypeError('Unsupported show source: ' + instruction.from.entity);
    }

    const destination = getOpponentAnimationDestination(instruction);
    const destinationWidth = instruction.to.entity === 'commonArea'
        ? cardWidth
        : mediumCardWidth;
    const card = createOpponentAnimationCard(
        getCardImgName(instruction.cardValue),
        source.coordinates,
        source.width
    );

    await animateOpponentCardPosition(card, destination, destinationWidth);
}

async function animateOpponentCardStack(stack) {
    if (!Array.isArray(stack)) {
        throw new TypeError('animation stack must be an array');
    }

    try {
        for (const instruction of stack) {
            await animateOpponentCard(instruction);
        }
    } finally {
        while (opponentAnimationObjects.length) {
            const card = opponentAnimationObjects.pop();
            if (card && card.scene) {
                card.setVisible(false).destroy();
            }
        }

        while (opponentAnimationEntities.length) {
            const entityName = opponentAnimationEntities.pop();
            if (entities[entityName] && entities[entityName].svgObject) {
                entities[entityName].svgObject.setVisible(false).destroy();
                entities[entityName].svgObject = false;
            }
        }
    }
}

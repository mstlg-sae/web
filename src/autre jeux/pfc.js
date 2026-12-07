const EMOJI = { pierre: '✊', feuille: '✋', ciseau: '✌️' };
const BEATS = { pierre: 'ciseau', feuille: 'pierre', ciseau: 'feuille' };

const playerScoreEl = document.getElementById('playerScore');
const computerScoreEl = document.getElementById('computerScore');
const playerChoiceEl = document.getElementById('playerChoice');
const computerChoiceEl = document.getElementById('computerChoice');
const resultEl = document.getElementById('result');
const buttons = document.querySelectorAll('.btn-choice');
const resetBtn = document.getElementById('reset');

let playerScore = 0;
let computerScore = 0;
let locked = false;

function randomChoice() {
  const keys = Object.keys(EMOJI);
  return keys[Math.floor(Math.random() * keys.length)];
}

function pop(el) {
  el.classList.remove('pop');
  void el.offsetWidth;
  el.classList.add('pop');
}

function play(player) {
  if (locked) return;
  locked = true;
  buttons.forEach(b => b.disabled = true);

  const computer = randomChoice();

  playerChoiceEl.textContent = EMOJI[player];
  computerChoiceEl.textContent = '❔';
  resultEl.textContent = '...';
  resultEl.className = 'result';
  pop(playerChoiceEl);

  setTimeout(() => {
    computerChoiceEl.textContent = EMOJI[computer];
    pop(computerChoiceEl);

    let msg, cls;
    if (player === computer) {
      msg = 'Égalité !';
      cls = 'draw';
    } else if (BEATS[player] === computer) {
      msg = 'Tu gagnes !';
      cls = 'win';
      playerScore++;
    } else {
      msg = 'Tu perds...';
      cls = 'lose';
      computerScore++;
    }

    resultEl.textContent = msg;
    resultEl.className = 'result ' + cls;
    playerScoreEl.textContent = playerScore;
    computerScoreEl.textContent = computerScore;

    locked = false;
    buttons.forEach(b => b.disabled = false);
  }, 550);
}

function reset() {
  playerScore = 0;
  computerScore = 0;
  playerScoreEl.textContent = '0';
  computerScoreEl.textContent = '0';
  playerChoiceEl.textContent = '❔';
  computerChoiceEl.textContent = '❔';
  resultEl.textContent = 'Choisis ton coup';
  resultEl.className = 'result';
  locked = false;
  buttons.forEach(b => b.disabled = false);
}

buttons.forEach(btn => {
  btn.addEventListener('click', () => play(btn.dataset.choice));
});
resetBtn.addEventListener('click', reset);

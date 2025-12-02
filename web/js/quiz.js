// ===== QUIZ SYSTEM =====

let currentQuiz = [];
let currentQuestionIndex = 0;
let selectedAnswer = null;
let quizScore = 0;
let currentQuizPoints = 0;

function initializeQuiz() {
  currentQuiz = [...quizQuestions].sort(() => Math.random() - 0.5).slice(0, 5);
  currentQuestionIndex = 0;
  selectedAnswer = null;
  quizScore = 0;
  currentQuizPoints = 0;

  document.getElementById("quiz-card").classList.remove("hidden");
  document.getElementById("quiz-complete").classList.add("hidden");

  loadQuestion();
}

function loadQuestion() {
  if (currentQuestionIndex >= currentQuiz.length) {
    completeQuiz();
    return;
  }

  const question = currentQuiz[currentQuestionIndex];
  selectedAnswer = null;

  document.getElementById("question-number").textContent =
    currentQuestionIndex + 1;
  document.getElementById("question-text").textContent = question.question;
  document.getElementById("question-points").textContent = question.points;
  document.getElementById("next-question").disabled = true;

  const optionsContainer = document.getElementById("quiz-options");
  optionsContainer.innerHTML = question.options
    .map(
      (option, index) => `
    <div class="quiz-option" data-index="${index}">
      <div class="option-content">
        <div class="option-letter">
          ${String.fromCharCode(65 + index)}
        </div>
        <span>${option}</span>
      </div>
    </div>
  `
    )
    .join("");

  // Add click handlers
  document.querySelectorAll(".quiz-option").forEach((option) => {
    option.addEventListener("click", function () {
      if (this.classList.contains("disabled")) return;

      selectedAnswer = parseInt(this.dataset.index);

      // Remove previous selection
      document.querySelectorAll(".quiz-option").forEach((opt) => {
        opt.classList.remove("correct", "wrong");
        opt.classList.add("disabled");
      });

      // Show result
      if (selectedAnswer === question.correct) {
        this.classList.add("correct");
        quizScore++;
        currentQuizPoints += question.points;
        quizStreak++;
        showConfetti();
      } else {
        this.classList.add("wrong");
        document
          .querySelectorAll(".quiz-option")
          [question.correct].classList.add("correct");
        quizStreak = 0;
      }

      document.getElementById("quiz-streak").textContent = quizStreak;
      document.getElementById("next-question").disabled = false;
    });
  });
}

function completeQuiz() {
  userPoints += currentQuizPoints;
  quizCompleted++;

  saveUserData();
  updatePointsDisplay();
  document.getElementById("quiz-completed").textContent = quizCompleted;

  document.getElementById("quiz-card").classList.add("hidden");
  document.getElementById("quiz-complete").classList.remove("hidden");
  document.getElementById("earned-points").textContent = currentQuizPoints;
  document.getElementById("quiz-score").textContent = quizScore;

  showToast(`Selamat! Anda mendapat ${currentQuizPoints} poin`, "success");
}

document.getElementById("next-question").addEventListener("click", () => {
  currentQuestionIndex++;
  loadQuestion();
});

document.getElementById("skip-question").addEventListener("click", () => {
  quizStreak = 0;
  document.getElementById("quiz-streak").textContent = quizStreak;
  currentQuestionIndex++;
  loadQuestion();
});

document.getElementById("restart-quiz").addEventListener("click", () => {
  initializeQuiz();
});

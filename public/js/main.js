/**
 * E-learning Bamako — Script d'interactivité Principal (JS)
 * Gère le lecteur vidéo, la progression, le quiz interactif et les certificats.
 */

document.addEventListener('DOMContentLoaded', () => {
    // Initialisation des différents modules selon la page active
    initVideoPlayer();
    initQuizEngine();
    initNavbarMobile();
});

/* ==========================================================================
   1. GESTION DU LECTEUR VIDÉO INTERACTIF (player.php)
   ========================================================================== */
function initVideoPlayer() {
    const playBtn = document.getElementById('play-pause-btn');
    const timeline = document.getElementById('video-timeline');
    const currentTimeEl = document.getElementById('current-time');
    const totalTimeEl = document.getElementById('total-time');
    const prevBtn = document.getElementById('prev-lesson-btn');
    const nextBtn = document.getElementById('next-lesson-btn');
    const progressFill = document.getElementById('progress-bar-fill');
    const progressPercentText = document.getElementById('progress-percent');
    const lessonItems = document.querySelectorAll('.lesson-item');

    if (!playBtn || !timeline) return; // Sécurité si on n'est pas sur player.php

    let isPlaying = false;
    let timer = null;
    let playTime = 12; // Temps de départ simulé (en secondes)
    const maxTime = 297; // Durée totale simulée (4:57)

    // Formater le temps (secondes -> MM:SS)
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }

    // Mettre à jour l'état visuel du lecteur
    function updatePlayerUI() {
        timeline.value = playTime;
        currentTimeEl.textContent = formatTime(playTime);
        totalTimeEl.textContent = formatTime(maxTime);
    }

    // Lecture / Pause
    function togglePlay() {
        if (isPlaying) {
            clearInterval(timer);
            playBtn.innerHTML = '▶'; // Icône Play
            isPlaying = false;
        } else {
            isPlaying = true;
            playBtn.innerHTML = '⏸'; // Icône Pause
            timer = setInterval(() => {
                if (playTime >= maxTime) {
                    clearInterval(timer);
                    isPlaying = false;
                    playBtn.innerHTML = '▶';
                    playTime = maxTime;
                    markLessonAsCompleted();
                } else {
                    playTime++;
                }
                updatePlayerUI();
            }, 1000);
        }
    }

    // Enregistrer la progression dans la base locale ou localStorage
    function markLessonAsCompleted() {
        const activeLessonId = document.getElementById('active-lesson-id')?.value;
        const courseId = document.getElementById('course-id')?.value;
        
        if (!activeLessonId || !courseId) return;

        // Récupérer la progression locale actuelle
        let completed = JSON.parse(localStorage.getItem(`course_${courseId}_completed`) || '[]');
        if (!completed.includes(activeLessonId)) {
            completed.push(activeLessonId);
            localStorage.setItem(`course_${courseId}_completed`, JSON.stringify(completed));
            
            // Calculer le nouveau pourcentage de complétion
            const totalLessons = parseInt(document.getElementById('total-lessons-count')?.value || '8');
            const percent = Math.min(Math.round((completed.length / totalLessons) * 100), 100);
            
            // Mettre à jour le design
            if (progressFill) progressFill.style.width = `${percent}%`;
            if (progressPercentText) progressPercentText.textContent = `${percent}%`;

            // Optionnel : Envoyer la progression à la base de données via AJAX PHP
            saveProgressToDatabase(courseId, percent);
        }
    }

    // Événements du lecteur
    playBtn.addEventListener('click', togglePlay);
    
    timeline.addEventListener('input', (e) => {
        playTime = parseInt(e.target.value);
        updatePlayerUI();
    });

    // Clic sur une leçon latérale pour changer de session
    lessonItems.forEach(item => {
        item.addEventListener('click', () => {
            lessonItems.forEach(l => l.classList.remove('bg-blue-50', 'border-blue-500'));
            item.classList.add('bg-blue-50', 'border-blue-500');
            
            // Réinitialiser la timeline de lecture
            playTime = 0;
            isPlaying = false;
            clearInterval(timer);
            playBtn.innerHTML = '▶';
            updatePlayerUI();
            
            // Charger les détails de la leçon
            const title = item.querySelector('.lesson-title').textContent;
            document.getElementById('current-playing-title').textContent = title;
        });
    });

    // Initialisation au chargement
    updatePlayerUI();
}

// Fonction AJAX pour sauvegarder la progression dans votre base de données MySQL
function saveProgressToDatabase(courseId, percent) {
    fetch('update_progress.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `course_id=${encodeURIComponent(courseId)}&progress=${percent}`
    })
    .then(response => response.json())
    .then(data => {
        console.log('Progression synchronisée avec MySQL !', data);
    })
    .catch(err => console.warn('Sauvegarde hors-ligne (localStorage utilisé).'));
}


/* ==========================================================================
   2. MOTEUR DU QUIZ ET CERTIFICATION (quiz.php)
   ========================================================================== */
function initQuizEngine() {
    const options = document.querySelectorAll('.quiz-option-btn');
    const confirmBtn = document.getElementById('confirm-answer-btn');
    const explanationBox = document.getElementById('explanation-box');
    const quizForm = document.getElementById('quiz-form');

    if (!options.length || !confirmBtn) return; // Sécurité si on n'est pas sur quiz.php

    let selectedOptionKey = null;

    // Sélection d'une option A, B, C
    options.forEach(btn => {
        btn.addEventListener('click', () => {
            // Empêcher de modifier après confirmation
            if (explanationBox && !explanationBox.classList.contains('hidden')) return;

            options.forEach(o => o.classList.remove('border-blue-500', 'bg-blue-50', 'text-blue-900'));
            btn.classList.add('border-blue-500', 'bg-blue-50', 'text-blue-900');
            selectedOptionKey = btn.getAttribute('data-key');
            
            // Activer le bouton de confirmation
            confirmBtn.removeAttribute('disabled');
            confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        });
    });

    // Clic sur Valider la réponse
    confirmBtn.addEventListener('click', () => {
        if (!selectedOptionKey) return;

        const correctAnswer = document.getElementById('correct-answer')?.value;
        const explanationText = document.getElementById('explanation-text-input')?.value;

        // Coloration des boutons selon le résultat
        options.forEach(btn => {
            const btnKey = btn.getAttribute('data-key');
            if (btnKey === correctAnswer) {
                btn.classList.add('border-green-500', 'bg-green-50', 'text-green-900');
            } else if (btnKey === selectedOptionKey) {
                btn.classList.add('border-red-500', 'bg-red-50', 'text-red-900');
            } else {
                btn.classList.add('opacity-50');
            }
        });

        // Affichage de l'explication
        if (explanationBox) {
            explanationBox.classList.remove('hidden');
            document.getElementById('explanation-content').textContent = explanationText;
        }

        // Remplir le champ de formulaire caché pour soumettre le résultat au serveur PHP
        const responseInput = document.getElementById(`q_response`);
        if (responseInput) responseInput.value = selectedOptionKey;

        // Remplacer le bouton par "Continuer"
        confirmBtn.classList.add('hidden');
        const nextBtn = document.getElementById('next-question-btn');
        if (nextBtn) nextBtn.classList.remove('hidden');
    });
}


/* ==========================================================================
   3. MENU MOBILE RESPONSIVE
   ========================================================================== */
function initNavbarMobile() {
    const menuToggle = document.getElementById('mobile-menu-toggle-btn');
    const mobileMenu = document.getElementById('mobile-nav-menu-box');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
}
let decisionBtn = document.getElementsByClassName('.decision')
let title = document.getElementsByClassName('.task-title')
let description = document.getElementsByClassName('.task-description')
let decision_val = decision.textContent;


document.querySelectorAll('.decision').forEach((decisionBtn) => {
    let description = decisionBtn.closest('.task-item').querySelector('.task-description');
    let title = decisionBtn.closest('.task-item').querySelector('.task-title');
    let count = 0;
    decisionBtn.addEventListener('click', () => {
        if (count === 0) {
            decisionBtn.textContent = 'Not Completed';
            description.style.textDecoration = 'line-through';
            title.style.textDecoration = 'line-through';
            count++;
            
        } else {
            decisionBtn.textContent = 'Completed';
            count = 0;
            description.style.textDecoration = 'none';
            title.style.textDecoration = 'none';
        }
    });
});
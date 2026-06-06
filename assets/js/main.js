// Scroll reveal animation
const revealElements = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, { threshold: 0.1 });
revealElements.forEach(el => observer.observe(el));

document.querySelectorAll('.save-job-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const jobId = this.dataset.jobId;
        const icon = this;
        fetch('save_job.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'job_id=' + jobId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                if(data.action === 'saved') {
                    icon.classList.remove('bi-bookmark');
                    icon.classList.add('bi-bookmark-fill');
                    icon.style.color = '#F66B28';
                } else {
                    icon.classList.remove('bi-bookmark-fill');
                    icon.classList.add('bi-bookmark');
                    icon.style.color = '#ccc';
                }
                alert(data.message);
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error(err));
    });
});

  
var jugadorLabels = document.querySelectorAll('.label');

jugadorLabels.forEach(function(label) {
    label.addEventListener('click', function() {
        if (this.style.backgroundColor === 'rgba(253, 189, 159, 0.8)') {
            this.style.backgroundColor = '';
            this.style.border = '';
            this.style.borderRadius = '';
        } else {
            this.style.backgroundColor = 'rgba(253, 189, 159, 0.8)';
            this.style.border = '1px solid black';
            this.style.borderRadius = '15px';

        }
    });
});

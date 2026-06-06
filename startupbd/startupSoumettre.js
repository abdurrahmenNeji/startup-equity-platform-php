document.getElementById('insererProjet').addEventListener('submit', function (event) {
    var title = document.getElementById('projectTitle').value.trim();
    var description = document.getElementById('projectDescription').value.trim();
    var sharesNumber = document.getElementById('sharesNumber').value;
    var shareValue = document.getElementById('shareValue').value;

    if (!title || !description || sharesNumber < 0 || shareValue < 0) {
        alert('Veuillez remplir correctement tous les champs.');
        event.preventDefault(); // This will prevent the form from being submitted
    }
});


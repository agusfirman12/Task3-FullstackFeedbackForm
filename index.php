<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg px-4" style="width: 36rem;">
            <div class="card-body">
                <div class="row">
                    <h2>Feedback Form</h2>
                    <form id="feedbackForm">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                    
                    <div class="row mt-3">
                        <hr>
                        <div id="feedbackList" style="max-height: 200px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>
        const apiUrl = 'http://localhost:8080/skilltest/Task3/api.php';

        window.onload = loadFeedback;

        function loadFeedback(){
            fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                const feedbackList = document.getElementById('feedbackList');
                feedbackList.innerHTML = '';
                data.data.forEach(feedback => {
                    const feedbackItem = document.createElement('div');
                    feedbackItem.classList.add('card', 'mb-3');
                    feedbackItem.innerHTML = `
                        <div class="card-body">
                            <div class="row mb-2">
                            <h5 class="card-title mb-0">${feedback.name}</h5>
                            <small class="card-text">${feedback.email}</small>
                            </div>
                            <p class="card-text">${feedback.comment}</p>
                        </div>
                    `;
                    feedbackList.appendChild(feedbackItem);
                });
            });
        }

        document.getElementById("feedbackForm").addEventListener("submit", function(event) {
            event.preventDefault();
            const name = document.getElementById("name").value;
            const email = document.getElementById("email").value;
            const message = document.getElementById("message").value;
            console.log(name, email, message);
            fetch(apiUrl, {
                method: 'POST',
                body: JSON.stringify({
                    name: name,
                    email: email,
                    message: message
                })
            })
            .then(response => response.json())
            .then(data => {
                // alert(data.message);
                loadFeedback();
            });
        });
    </script>

</body>
</html>
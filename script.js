document.getElementById('regForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const messageDiv = document.getElementById('message');
    const formData = new FormData(this);

    const name = formData.get('name');
    const email = formData.get('email');
    const course = formData.get('course');

   
    messageDiv.className = "";
    messageDiv.textContent = "";

 
    if (!name.trim() || !email.trim() || !course.trim()) {
        messageDiv.textContent = "Please fill in all fields.";
        messageDiv.className = "error";
        return;
    }

    fetch('backend.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        messageDiv.textContent = data.message;

        if (data.status === "success") {
            messageDiv.className = "success";
            document.getElementById('regForm').reset();
        } else {
            messageDiv.className = "error";
        }

    })
    .catch(error => {
        console.error("Error:", error);
        messageDiv.textContent = "Server connection error. Please try again.";
        messageDiv.className = "error";
    });
});

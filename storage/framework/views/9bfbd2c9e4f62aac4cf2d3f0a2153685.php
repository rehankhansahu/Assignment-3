<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeakList - Your To-Do Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            transition: background-color 0.3s ease;
        }
        .dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }
        .card {
            border: none;
            border-radius: 12px;
        }
        .table-dark {
            background-color: #1e1e1e;
        }
    </style>
</head>
<body data-bs-theme="light">

    <div class="container mt-3">
        <!-- Dark Mode Toggle -->
        <div class="d-flex justify-content-end mb-3">
            <button id="themeToggle" class="btn btn-outline-secondary">
                <i class="fas fa-moon"></i>
            </button>
        </div>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggle = document.getElementById('themeToggle');
        const body = document.body;

        // Load saved theme
        if (localStorage.getItem('theme') === 'dark') {
            body.setAttribute('data-bs-theme', 'dark');
            toggle.innerHTML = '<i class="fas fa-sun"></i>';
        }

        toggle.addEventListener('click', () => {
            if (body.getAttribute('data-bs-theme') === 'dark') {
                body.setAttribute('data-bs-theme', 'light');
                toggle.innerHTML = '<i class="fas fa-moon"></i>';
                localStorage.setItem('theme', 'light');
            } else {
                body.setAttribute('data-bs-theme', 'dark');
                toggle.innerHTML = '<i class="fas fa-sun"></i>';
                localStorage.setItem('theme', 'dark');
            }
        });
    </script>
</body>
</html><?php /**PATH D:\Study\Web Development\projects\todo-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>
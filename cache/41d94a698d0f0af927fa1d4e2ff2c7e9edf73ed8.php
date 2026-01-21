<!DOCTYPE html>
<html>
<head>
    <title>Employee Database</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff; /* light blue */
            color: #0d47a1; /* dark blue text */
            margin: 0;
            padding: 20px;
        }

        header h1 {
            color: #1565c0; /* strong blue */
            margin-bottom: 10px;
        }

        a {
            color: #1e88e5;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            color: #0d47a1;
            text-decoration: underline;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 15px;
        }

        main {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
        }

        footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 2px solid #1e88e5;
            color: #1565c0;
            text-align: center;
        }
    </style>
</head>

<body>

<header>
    <h1>Employee Database</h1>
</header>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer>
    © 2026 Employee App
</footer>

</body>
</html>
<?php /**PATH C:\xampp9\htdocs\week8fsd\app\views/layout.blade.php ENDPATH**/ ?>
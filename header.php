<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Student Portal</title>
                <style>
                        * { box-sizing: border-box; font-family: Arial, sans-serif; }
                                body { margin: 0; background-color: #f4f6f9; color: #333; }
                                        header { background: #0284c7; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
                                                nav a { color: white; text-decoration: none; margin-left: 1rem; font-weight: bold; }
                                                        nav a:hover { text-decoration: underline; }
                                                                .container { max-width: 800px; margin: 2rem auto; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
                                                                        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
                                                                                th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
                                                                                        th { background-color: #0284c7; color: white; }
                                                                                                .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
                                                                                                        .btn-blue { background: #2563eb; color: white; }
                                                                                                                .btn-red { background: #dc2626; color: white; }
                                                                                                                        .btn-green { background: #16a34a; color: white; }
                                                                                                                                form { display: flex; flex-direction: column; gap: 1rem; }
                                                                                                                                        input, select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
                                                                                                                                            </style>
                                                                                                                                            </head>
                                                                                                                                            <body>
                                                                                                                                                <header>
                                                                                                                                                        <h2>Student Management System</h2>
                                                                                                                                                                <nav>
                                                                                                                                                                            <a href="index.php">Home Page</a>
                                                                                                                                                                                        <a href="view.php">View Records</a>
                                                                                                                                                                                                    <a href="add.php">Add Student</a>
                                                                                                                                                                                                                <a href="manage.php">Manage Records</a>
                                                                                                                                                                                                                        </nav>
                                                                                                                                                                                                                            </header>
                                                                                                                                                                                                                                <div class="container">
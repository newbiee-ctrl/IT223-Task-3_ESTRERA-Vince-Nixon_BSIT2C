<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SQL Functions Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-4">
        <h2 class="mb-4">IT223 – SQL Functions Demo</h2>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tr>
                        <th>SQL Function</th>
                        <th>Description</th>
                        <th>Example Code</th>
                        <th>Example Output</th>
                    </tr>

                    <tr>
                        <td>COUNT()</td>
                        <td>Counts total records</td>
                        <td>SELECT COUNT(*) FROM students;</td>
                        <td><a href="count.php" target="_blank">View Output</a></td>
                    </tr>

                    <tr>
                        <td>AVG()</td>
                        <td>Gets average grade</td>
                        <td>SELECT AVG(grade) FROM students;</td>
                        <td><a href="average.php" target="_blank">View Output</a></td>
                    </tr>

                    <tr>
                        <td>UPPER()</td>
                        <td>Converts text to uppercase</td>
                        <td>SELECT UPPER(CONCAT(fname, ' ', lname)) FROM students;</td>
                        <td><a href="upper.php" target="_blank">View Output</a></td>
                    </tr>

                    <tr>
                        <td>CONCAT()</td>
                        <td>Combines first + last name and course</td>
                        <td>SELECT CONCAT(fname, ' ', lname, ' - ', course) FROM students;</td>
                        <td><a href="concat.php" target="_blank">View Output</a></td>
                    </tr>

                    <tr>
                        <td>NOW()</td>
                        <td>Shows current date & time</td>
                        <td>SELECT NOW();</td>
                        <td><a href="now.php" target="_blank">View Output</a></td>
                    </tr>

                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
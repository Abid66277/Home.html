<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records Portal</title>
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #a855f7;
            --accent: #f43f5e;
            --bg-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #f43f5e 100%);
            --glass-bg: rgba(255, 255, 255, 0.95);
            --text-dark: #1e293b;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 800px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        h2 { text-align: center; color: var(--text-dark); font-size: 28px; margin-bottom: 30px; letter-spacing: -0.5px; }

        .search-box { display: flex; gap: 12px; }
        input[type="text"] {
            flex: 1; padding: 16px 24px; border: 2px solid #e2e8f0; border-radius: 14px;
            font-size: 16px; outline: none; transition: 0.3s;
        }
        input[type="text"]:focus { border-color: var(--secondary); box-shadow: 0 0 15px rgba(168, 85, 247, 0.2); }
        
        .btn-search {
            background: var(--bg-gradient); color: white; border: none; padding: 16px 32px;
            border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-search:hover { transform: scale(1.03); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 20px; overflow: hidden; border-radius: 16px; border: 1px solid #eee; }
        thead { background: var(--bg-gradient); color: white; }
        th { padding: 18px; font-weight: 600; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; text-align: left; }
        td { padding: 18px; border-bottom: 1px solid #f1f5f9; background: white; color: var(--text-dark); font-size: 14px; }
        
        .id-pill { background: #f1f5f9; padding: 4px 10px; border-radius: 8px; font-weight: 700; color: var(--secondary); font-size: 11px; }
        .name-cell { font-weight: 600; color: #334155; }
        
        .class-badge {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
            padding: 5px 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
        }

        .btn-new { display: inline-block; margin-top: 25px; color: var(--primary); text-decoration: none; font-weight: 700; font-size: 14px; transition: 0.2s; }
        .btn-new:hover { color: var(--accent); }
        .error-msg { background: #fff1f2; color: #e11d48; padding: 15px; border-radius: 12px; border: 1px solid #fda4af; margin: 10px 0; font-size: 14px; }
    </style>
</head>
<body>

<div class="glass-card">
    <?php
    $is_searched = ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['search_query']));

    if (!$is_searched): ?>
        <h2>Student Records Portal</h2>
        <form class="search-box" action="" method="POST">
            <input type="text" name="search_query" placeholder="Enter Admission No..." required>
            <button type="submit" class="btn-search">FIND NOW</button>
        </form>
    <?php else: ?>
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin:0;">Record Details</h2>
            <a href="search.php" class="btn-new">↺ NEW SEARCH</a>
        </div>
        
        <?php
        $search_term = trim($_POST['search_query']);
        $db_path = realpath("C:\\xampp\\htdocs\\mywebsite\\easy.accdb");

        try {
            if (!$db_path) {
                throw new Exception("Database file not found at the specified path.");
            }

            // Connection string for Microsoft Access
            $dsn = "odbc:Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=$db_path";
            $pdo = new PDO($dsn, "Admin", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // EXACT MATCH LOGIC: Using '=' and no wildcards
            $stmt = $pdo->prepare("SELECT * FROM [easy] WHERE [Admission_Number] = ?");
            $stmt->execute([$search_term]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($results) {
                echo "<table>
                        <thead>
                            <tr>
                                <th>Roll No.</th>
                                <th>Admission No</th>
                                <th>Full Name</th>
                                <th>Class</th> 
                            </tr>
                        </thead>
                        <tbody>";
                foreach ($results as $row) {
                    echo "<tr>";
                    echo "<td><span class='id-pill'>#" . htmlspecialchars($row['Roll_No'] ?? '0') . "</span></td>";
                    echo "<td><strong>" . htmlspecialchars($row['Admission_Number'] ?? '-') . "</strong></td>";
                    echo "<td class='name-cell'>" . htmlspecialchars($row['Student_Name'] ?? 'N/A') . "</td>";
                    echo "<td><span class='class-badge'>" . htmlspecialchars($row['Class'] ?? 'N/A') . "</span></td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<div style='text-align:center; padding: 40px;'>
                        <p style='color:#64748b; margin:0;'>No record found matching exactly: <strong>\"$search_term\"</strong></p>
                        <p style='font-size:12px; color:#94a3b8; margin-top:10px;'>Check for typos or extra spaces.</p>
                      </div>";
            }
        } catch (Exception $e) {
            echo "<div class='error-msg'><strong>System Error:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
        }
        ?>
    <?php endif; ?>
</div>

</body>
</html>

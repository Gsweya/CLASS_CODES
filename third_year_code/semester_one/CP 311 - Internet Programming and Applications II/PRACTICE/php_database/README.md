# CP 311: PHP with Database (practice)

Practice code for the lecture **PHP_Database_Connection.pptx**, the classroom activity (slide 34), and 5 things to know for the exam.
The code follows the style of the slides: plain `if`, `while`, `foreach`, no lambdas.

---

## How to run (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`), click the **SQL** tab and run `setup.sql`.
   It creates `college_db` and the `student` table with sample students.
3. Copy the `php_database` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/php_database/`. Every file is linked from there.

All files connect like the slides do: host `localhost`, user `root`, empty password `""`, database `college_db`.
If your MySQL has a password, change it in the connect line of the file you are running (and in `Database.php`).

> The lecture calls the table `students`. Here it is `student` (singular), so the SQL says `FROM student`.

---

## Folder map

| Folder / file | What it is |
|---|---|
| `setup.sql` | Create the database, the table and sample records (slide 5-6) |
| `Database.php` | The reusable Database class (slide 31) |
| `lecture/` | One file for each code example on the slides |
| `activity/` | Classroom activity: Student Manager (list, search, add, edit, delete) |
| `show_in_table/` | Retrieve records and show them as a list or an HTML table |
| `must_know/` | The 5 must-know tasks |

---

## Lecture files

| File | Slide | What it shows |
|---|---|---|
| `01_connect_procedural.php` | 8 | `mysqli_connect()`, `mysqli_connect_error()`, `mysqli_close()` |
| `02_connect_oop.php` | 11 | `new mysqli()`, `$conn->connect_error`, `$conn->close()` |
| `03_connect_pdo.php` | 14 | `new PDO()`, `PDO::ERRMODE_EXCEPTION`, `try / catch` |
| `04_select_procedural.php` | 10 | `mysqli_query()` + `mysqli_fetch_assoc()` |
| `05_select_oop.php` | 13 | `$conn->query()` + `$result->fetch_assoc()` |
| `06_select_pdo.php` | 16 | `$conn->query()` + `$stmt->fetch(PDO::FETCH_ASSOC)` |
| `07_sql_injection_demo.php` | 19 | Type `' OR '1'='1`: the unsafe query shows everyone, the prepared one shows nobody |
| `08_prepared_select_procedural.php` | 21 | `mysqli_prepare()`, `mysqli_stmt_bind_param()`, `mysqli_stmt_execute()` |
| `09_prepared_insert_oop.php` | 23 | `$conn->prepare()`, `bind_param("sss", ...)`, `execute()` |
| `10_prepared_insert_pdo_named.php` | 25 | `VALUES (:name, :regNo, :email)` |
| `11_prepared_insert_pdo_question.php` | 26 | `VALUES (?, ?, ?)` with PDO |
| `12_pdo_crud.php` | 28 | PDO SELECT, UPDATE and DELETE |
| `13_database_class.php` | 32 | `require_once "../Database.php"`, `new Database()`, `connect()` |

Files 09, 10 and 11 add a student **every time you open them**. File 12 updates the student with `id = 1`; its DELETE lines are commented out so you don't lose data by accident.

---

## Retrieve and show records (list and table)

| File | What it shows |
|---|---|
| `1_print_list.php` | `while` + `echo` one line per student, then the same rows inside `<ol><li>` |
| `2_table_procedural.php` | Table with MySQLi Procedural, `mysqli_num_rows()` for "No students found" |
| `3_table_oop.php` | Table with MySQLi OOP, `$result->num_rows` |
| `4_table_pdo.php` | Table with PDO, `fetchAll()` + `foreach` |
| `5_table_html_style.php` | Normal HTML table with `<?php while (...) { ?> ... <?php } ?>` inside |
| `6_search_table.php` | Search form (`$_GET`) + `LIKE ?` prepared statement, results in a table |

### The table pattern

```php
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Full name</th></tr>";    // 1. heading row once, before the loop

while ($row = $result->fetch_assoc()) {           // 2. one loop turn = one student
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";           // 3. one <td> per column
    echo "<td>" . $row['full_name'] . "</td>";
    echo "</tr>";
}

echo "</table>";                                  // 4. close the table after the loop
```

---

## Must know

| # | Task | File |
|---|---|---|
| 1 | Take input from a form and save it in the database | `1_form.html` + `1_save.php` |
| 2 | Validate a form with PHP | `2_validate_form.php` |
| 3 | Receive data from XML (and save it in the database) | `3_read_xml.php` + `students.xml` |
| 4 | Extract data from the SQL database | `4_fetch_from_db.php` |
| 5 | Insert and store data from a form into the database (with validation) | `5_insert_form_to_db.php` |

### The form → database pattern

```php
if (isset($_POST['submit'])) {                    // 1. was the form submitted?
    $name = $_POST['full_name'];                  // 2. read the input

    if ($name == "") {                            // 3. validate
        $nameErr = "Name is required";
    } else {
        $sql = "INSERT INTO student (full_name) VALUES (?)";
        $stmt = $conn->prepare($sql);             // 4. prepared INSERT
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
}
```

---

## The three methods side by side (slide 17, 33)

| | MySQLi Procedural | MySQLi OOP | PDO |
|---|---|---|---|
| Connect | `mysqli_connect(...)` | `new mysqli(...)` | `new PDO("mysql:host=...;dbname=...", ...)` |
| Run a query | `mysqli_query($conn, $sql)` | `$conn->query($sql)` | `$conn->query($sql)` |
| Get a row | `mysqli_fetch_assoc($result)` | `$result->fetch_assoc()` | `$stmt->fetch(PDO::FETCH_ASSOC)` |
| Prepare | `mysqli_prepare($conn, $sql)` | `$conn->prepare($sql)` | `$conn->prepare($sql)` |
| Bind values | `mysqli_stmt_bind_param($stmt, "sss", ...)` | `$stmt->bind_param("sss", ...)` | `$stmt->execute([...])` |
| Placeholders | `?` | `?` | `?` or `:name` |
| Close | `mysqli_close($conn)` | `$conn->close()` | (closes by itself) |
| Databases | MySQL only | MySQL only | Many (through drivers) |

**Type letters for `bind_param`:** `s` = string, `i` = integer, `d` = double, `b` = blob. One letter for each `?`.

---

## Review questions (slide 35): short answers

**1. What is the role of PHP when working with a database?**
PHP runs on the server. It receives the user's request (for example a form), validates the input, sends SQL commands to MySQL, receives the results and sends them back to the browser as HTML.

**2. Explain the three methods of connecting PHP to MySQL.**
MySQLi Procedural uses functions (`mysqli_connect()`, `mysqli_query()`). MySQLi OOP uses an object and its methods (`new mysqli()`, `$conn->query()`). PDO uses an object-oriented interface that works with many database systems through drivers (`new PDO()`, `$conn->prepare()`).

**3. What is the difference between MySQLi OOP and PDO?**
MySQLi works only with MySQL, while PDO supports many databases. MySQLi binds values with `bind_param()` and type letters (`"sss"`). PDO passes values to `execute([...])` without type letters and also supports named placeholders like `:email`.

**4. What is a prepared statement?**
An SQL query prepared separately from its values. Placeholders (`?` or `:name`) stand for the values, which are supplied later.

**5. Explain the purpose of `bind_param()` in MySQLi.**
It binds PHP variables to the `?` placeholders in order and states each value's type (`s`, `i`, `d`, `b`). Example: `$stmt->bind_param("sss", $name, $regNo, $email);`

**6. What is the difference between a question-mark placeholder and a named placeholder?**
A `?` is matched by position, so the values must be in the same order. A named placeholder such as `:email` is matched by name, so it is easier to read. MySQLi supports only `?`. PDO supports both.

**7. How do prepared statements help prevent SQL injection?**
The SQL command and the values are sent separately, so the database treats user input only as data, never as part of the SQL command. See `07_sql_injection_demo.php`.

---

## Security reminders (slide 29)

- Never put user input straight into SQL. Use prepared statements.
- Validate input on the server.
- Use `htmlspecialchars()` when printing user input back into the page.
- Do not show database passwords or detailed error messages to users.

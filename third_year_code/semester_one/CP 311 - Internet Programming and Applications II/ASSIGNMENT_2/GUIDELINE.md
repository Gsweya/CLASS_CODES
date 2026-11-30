# CP 311 Lab Work (Week 5) — Student Management System (PHP OOP)

**Course:** CP 311 – Internet Programming and Applications II
**Topic:** Object-Oriented Programming in PHP
**Task sheet:** `Lab Work (Week 5).pdf`

Each part has its own file, `question_a.php` to `question_f.php`. Every file runs **on its own**: it contains all the classes it needs plus a small demo at the bottom. `question_f.php` is the full system (A–E together).

---

## 1. How to run

```bash
cd ASSIGNMENT_2
php question_f.php            # prints in the terminal
```

Or with XAMPP: copy the folder into `htdocs`, start Apache, open `http://localhost/ASSIGNMENT_2/question_f.php`.
The line `if (PHP_SAPI !== 'cli') header('Content-Type: text/plain');` makes the browser show the `\n` line breaks as plain text, the same as the terminal.

---

## 2. The 8 OOP words the lab asks for (one line each)

| Word | Meaning | Where in the code |
|---|---|---|
| **Class** | A blueprint | `class Student { ... }` |
| **Object** | One real thing made from the blueprint | `$s = new Student(...)` |
| **Constructor** | Runs automatically on `new`, fills the properties | `__construct(...)` |
| **Encapsulation** | Data is `private`, reached only through methods | `private $email;` + `get_email()` / `set_email()` |
| **Inheritance** | A child class reuses a parent class | `class UndergraduateStudent extends Student` |
| **Overriding** | The child rewrites a parent method | `displayStudentDetails()` in each child |
| **Polymorphism** | Same call, different result depending on the object | `displayStudent($anyStudent)` |
| **Interface** | A contract: "you MUST have this method" | `interface Enrollable` + `implements Enrollable` |

---

## 3. Part by part

### A. Student class (`question_a.php`)

```php
class Student {
    private $studentId;                 // private = only this class can touch it
    ...
    public function __construct($studentId, $fullName, $email, $programme, $yearOfStudy) {
        $this->studentId = $studentId;  // $this = "the object being built"
        ...
    }
    public function get_email() { return $this->email; }       // getter: read
    public function set_email($email) { $this->email = $email; } // setter: change
    public function displayStudentDetails() { echo "Student ID: " . $this->studentId . "\n"; ... }
}
```

- `$this->x` is the object's own property. `.` joins strings. `"\n"` is a new line.
- Setters exist only for details that may change (email, programme, year). `studentId` and `fullName` have **no setter**, so nobody can change them after creation.

### B. Inheritance (`question_b.php`)

```php
class UndergraduateStudent extends Student {
    private $yearOfStudy;                                   // the extra property

    public function __construct($studentId, $fullName, $email, $programme, $yearOfStudy) {
        parent::__construct($studentId, $fullName, $email, $programme); // let Student fill its part
        $this->yearOfStudy = $yearOfStudy;                              // then fill ours
    }

    public function displayStudentDetails() {               // OVERRIDE
        parent::displayStudentDetails();                    // print the common part
        echo "Year Of Study: " . $this->yearOfStudy . "\n"; // add the extra part
    }
}
```

`PostgraduateStudent` is the same, but with `$researchArea`.

- `extends` = inherit everything public from Student.
- `parent::method()` = call the parent's version.
- From Part B on, `yearOfStudy` lives in `UndergraduateStudent`, not in `Student`, because the sheet calls it the undergraduate's *additional* property. A postgraduate has a research area instead.
- `#[Override]` (above the method) is optional. It asks PHP 8.3+ to check that the parent really has that method. Older PHP treats it as a comment.

### C. Polymorphism (`question_c.php`)

```php
function displayStudent(Student $student) {   // accepts ANY Student (or child of Student)
    $student->displayStudentDetails();         // PHP runs the version of the REAL object
}

displayStudent($undergraduate);  // prints "Year Of Study ..."
displayStudent($postgraduate);   // prints "Research Area ..."
```

Same function, same line of code, **different output**. That is polymorphism. The type hint `Student $student` works because an Undergraduate **is a** Student.

### D. Interface + no duplicate registration (`question_d.php`)

```php
interface Enrollable {
    public function enrollCourse($courseCode);   // no body: just the rule
}

class Student implements Enrollable {
    private $enrolledCourses = [];               // the data structure: an array

    public function enrollCourse($courseCode) {
        if (in_array($courseCode, $this->enrolledCourses)) {   // already there?
            echo "Already registered for " . $courseCode . "\n";
            return;                                             // stop
        }
        $this->enrolledCourses[] = $courseCode;                 // [] = add to the end
        echo "Successfully registered for " . $courseCode . "\n";
    }
}
```

- `implements Enrollable` = Student **must** have `enrollCourse()`, or PHP gives a fatal error.
- `in_array(value, array)` returns true if the value is already in the array. This is the whole duplicate check.

### E. Course class + validation (`question_e.php`)

```php
public function __construct($courseCode, $courseName, $creditHours) {
    if (!is_int($creditHours) || $creditHours < 1 || $creditHours > 6) {
        throw new InvalidArgumentException("Invalid credit hours ...");
    }
    ...
}
```

```php
try {
    $bad = new Course("CP 999", "Bad Course", -3);
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
```

- Validation is in the **constructor**, so an invalid Course can never exist.
- `throw` stops the constructor. `try { } catch { }` catches the error so the program keeps going and prints a message.
- Valid = a whole number from 1 to 6 (so `-3`, `0`, `3.4`, `"abc"` and `99` are all refused).

### F. System demonstration (`question_f.php`)

It puts A–E together and shows them in 5 numbered sections:

1. Displays 3 courses.
2. **Validation:** tries to create a course with `-3` credit hours, which is caught.
3. **Registration:** 2 undergraduates + 1 postgraduate enroll; two duplicate attempts are refused.
4. **Polymorphism:** a `foreach` over `[$undergrad_one, $undergrad_two, $postgrad_one]` calls `displayStudent($student)` on each.
5. **Encapsulation:** changes year/email with setters, then displays again.

One difference from part D: in F, `enrollCourse()` takes a whole **`Course` object** instead of only the code. That way each student can list full course details (`getEnrolledCoursesInfo()`). Because it stores objects, the duplicate check compares codes in a `foreach`:

```php
foreach ($this->enrolledCourses as $enrolled) {
    if ($enrolled->get_courseCode() === $course->get_courseCode()) { ...refuse...; return; }
}
```

If the lecturer wants the exact signature from the sheet, `enrollCourse($courseCode)`, use the part D version (`in_array`).

---

## 4. Short exam version (everything in ~60 lines)

The same system, written as short as possible. Write this if you're asked to do the whole lab on paper.

```php
<?php
interface Enrollable {
    public function enrollCourse($courseCode);
}

class Course {
    private $code, $name, $credits;

    public function __construct($code, $name, $credits) {
        if (!is_int($credits) || $credits < 1 || $credits > 6) {
            throw new InvalidArgumentException("Invalid credit hours: $credits");
        }
        $this->code = $code; $this->name = $name; $this->credits = $credits;
    }
    public function getCode() { return $this->code; }
    public function displayCourseDetails() {
        echo "$this->code - $this->name ($this->credits credits)\n";
    }
}

class Student implements Enrollable {
    private $id, $name, $email, $programme;
    private $courses = [];

    public function __construct($id, $name, $email, $programme) {
        $this->id = $id; $this->name = $name; $this->email = $email; $this->programme = $programme;
    }
    public function getName()       { return $this->name; }
    public function setEmail($email) { $this->email = $email; }

    public function enrollCourse($courseCode) {
        if (in_array($courseCode, $this->courses)) {
            echo "$this->name: already registered for $courseCode\n";
            return;
        }
        $this->courses[] = $courseCode;
        echo "$this->name: registered for $courseCode\n";
    }
    public function displayStudentDetails() {
        echo "ID: $this->id | Name: $this->name | Email: $this->email | Programme: $this->programme\n";
    }
}

class UndergraduateStudent extends Student {
    private $year;
    public function __construct($id, $name, $email, $programme, $year) {
        parent::__construct($id, $name, $email, $programme);
        $this->year = $year;
    }
    public function displayStudentDetails() {
        parent::displayStudentDetails();
        echo "Undergraduate, Year $this->year\n";
    }
}

class PostgraduateStudent extends Student {
    private $research;
    public function __construct($id, $name, $email, $programme, $research) {
        parent::__construct($id, $name, $email, $programme);
        $this->research = $research;
    }
    public function displayStudentDetails() {
        parent::displayStudentDetails();
        echo "Postgraduate, Research: $this->research\n";
    }
}

function displayStudent(Student $student) {      // polymorphism
    $student->displayStudentDetails();
}

// ---- Demo ----
$c1 = new Course("CP 311", "Internet Programming II", 3);
$c2 = new Course("CP 313", "Mobile Application Development", 3);
$c3 = new Course("CP 315", "Database Systems II", 2);
foreach ([$c1, $c2, $c3] as $c) { $c->displayCourseDetails(); }

try { new Course("CP 999", "Bad", -3); }
catch (InvalidArgumentException $e) { echo "Error: " . $e->getMessage() . "\n"; }

$u1 = new UndergraduateStudent("T24-001", "Asha", "asha@example.com", "CS", 3);
$u2 = new UndergraduateStudent("T24-002", "Juma", "juma@example.com", "SE", 2);
$p1 = new PostgraduateStudent("P24-001", "Neema", "neema@example.com", "CS", "Machine Learning");

$u1->enrollCourse($c1->getCode());
$u1->enrollCourse($c1->getCode());   // duplicate -> refused
$p1->enrollCourse($c3->getCode());

foreach ([$u1, $u2, $p1] as $s) { displayStudent($s); }
```

Notes on the short version:
- `private $code, $name, $credits;` declares several properties on one line.
- Inside double quotes, `"$this->name"` puts the value straight into the string, so you don't need `.` to join.
- It uses `getCode()`-style names. Your files use `get_courseCode()`. Both are fine; just stay consistent.

---

## 5. Common mistakes to avoid

- Forgetting `parent::__construct(...)` in a child constructor. The parent's properties then stay empty.
- Writing `$this.name` (Java style) instead of `$this->name`.
- Accessing a parent's `private` property from the child. It is not allowed; use the parent's getter, or `parent::displayStudentDetails()`.
- Forgetting `return;` after the "already registered" message. The duplicate would then still be added.
- Missing `\n`, so all output ends up on one line.

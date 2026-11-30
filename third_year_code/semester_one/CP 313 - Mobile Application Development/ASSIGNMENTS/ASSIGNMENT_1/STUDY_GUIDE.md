# CP 313 Lab Work — Study Guide (Questions 1–4)

All four apps use the **same simple pattern**, so you only have to memorise it once:

1. **Layout** = a vertical `LinearLayout` (views stack top to bottom).
2. **Button click** = `android:onClick="methodName"` in the XML.
3. **Java** = a matching method `public void methodName(View v) { ... }` in the Activity.
4. **Every Activity** must be declared in `AndroidManifest.xml`.

---

## 0. The skeleton every Activity starts with

```java
public class MainActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);         // always first
        setContentView(R.layout.activity_main);     // show the XML layout
    }

    public void myButton(View v) {                  // android:onClick="myButton"
        // what happens on click
    }
}
```

| Piece | Meaning |
|---|---|
| `extends AppCompatActivity` | This class is a screen. |
| `onCreate()` | Called once when the screen is created. Set up views here. |
| `setContentView(R.layout.x)` | Loads `res/layout/x.xml` as the screen. |
| `findViewById(R.id.y)` | Gets the Java object for the view with `android:id="@+id/y"`. |
| `android:onClick="m"` | Android calls `public void m(View v)` on click. Method must be **public**, return **void**, take **one `View`**. |

Manifest entry for a second screen:

```xml
<activity android:name=".SecondActivity" />
```

### Two kinds of Intent (the key idea of this lab)

| Explicit Intent | Implicit Intent |
|---|---|
| Names the exact class: `new Intent(this, SecondActivity.class)` | Names an **action**: `new Intent(Intent.ACTION_VIEW, uri)` |
| Opens a screen **in your app** (Q1, Q2, Q3) | Android picks **another app** that can do it (Q4) |

---

## Question One — Open a screen and go back

**Task:** MainActivity has "Go to Second Screen"; SecondActivity has "Back".

```java
// MainActivity
public void goToSecond(View v) {
    Intent intent = new Intent(this, SecondActivity.class);
    startActivity(intent);
}

// SecondActivity
public void goBack(View v) {
    finish();
}
```

- `new Intent(this, SecondActivity.class)` — "from this screen, to SecondActivity".
- `startActivity(intent)` — opens it on top (Android keeps a **back stack** of screens).
- `finish()` — closes the current screen, so the one under it (MainActivity) shows again. No new Intent is needed to go back.

---

## Question Two — Form + validation + send data

**Task:** Full Name, Reg No, Course (Spinner), Submit. Validate, then show the details in DisplayActivity.

**Spinner items, with no adapter code** — put the list in `res/values/strings.xml`:

```xml
<string-array name="courses">
    <item>Select a course</item>
    <item>BSc - Computer Science</item>
    ...
</string-array>
```

and point the Spinner at it in the layout: `android:entries="@array/courses"`.

**MainActivity — read, validate, send:**

```java
public void submit(View v) {
    String name   = etName.getText().toString().trim();
    String regNo  = etRegNo.getText().toString().trim();
    String course = spCourse.getSelectedItem().toString();

    if (name.isEmpty() || regNo.isEmpty() || spCourse.getSelectedItemPosition() == 0) {
        Toast.makeText(this, "Please fill in all fields", Toast.LENGTH_SHORT).show();
        return;                                   // stop here, don't open the next screen
    }

    Intent intent = new Intent(this, DisplayActivity.class);
    intent.putExtra("name", name);
    intent.putExtra("regNo", regNo);
    intent.putExtra("course", course);
    startActivity(intent);
}
```

**DisplayActivity — receive and show:**

```java
String name = getIntent().getStringExtra("name");   // same key as putExtra
...
tvDetails.setText("Full Name: " + name + "\nReg No: " + regNo + "\nCourse: " + course);
```

- `getText().toString().trim()` — EditText text as a String, without extra spaces.
- `getSelectedItemPosition() == 0` — the user left the "Select a course" item, so it counts as empty.
- `Toast` — a small popup message that fades away.
- `putExtra(key, value)` / `getStringExtra(key)` — the data travels inside the Intent. **The keys must match exactly** (that was the bug in the old Q3).
- `getIntent()` — the Intent that opened this screen.

---

## Question Three — Get a result back from a screen

**Task:** "Choose Colour" opens ColorActivity (Red/Green/Blue). The chosen colour comes back and colours MainActivity's TextView.

The difference from Q2: data goes **back** to the screen that opened it.

**MainActivity — launch and wait for the answer:**

```java
ActivityResultLauncher<Intent> launcher = registerForActivityResult(
        new ActivityResultContracts.StartActivityForResult(),
        result -> {                                        // runs when ColorActivity closes
            if (result.getResultCode() == RESULT_OK) {
                Intent data = result.getData();
                tvColour.setText(data.getStringExtra("name"));
                tvColour.setBackgroundColor(data.getIntExtra("colour", Color.WHITE));
            }
        });

public void chooseColour(View v) {
    launcher.launch(new Intent(this, ColorActivity.class)); // launch, NOT startActivity
}
```

**ColorActivity — send the answer and close:**

```java
public void pickRed(View v)   { sendBack("Red", Color.RED); }
public void pickGreen(View v) { sendBack("Green", Color.GREEN); }
public void pickBlue(View v)  { sendBack("Blue", Color.BLUE); }

private void sendBack(String name, int colour) {
    Intent result = new Intent();          // no target: just a "parcel" for the data
    result.putExtra("name", name);
    result.putExtra("colour", colour);
    setResult(RESULT_OK, result);          // 1. attach the answer
    finish();                              // 2. close -> the launcher's code runs
}
```

- `registerForActivityResult(...)` — must be a **field** (created before the screen starts), not inside a click method.
- `result -> { ... }` is a **lambda**: a short way to write the callback.
- `RESULT_OK` — the user picked a colour. If they press Back instead, the code is `RESULT_CANCELED` and nothing changes.
- `Color.RED` etc. are ready-made `int` colours. `getIntExtra(key, default)` needs a default value.

> **Older exam-style alternative** (deprecated but still works): `startActivityForResult(intent, 1);` plus overriding `onActivityResult(int requestCode, int resultCode, Intent data)`. Use the launcher unless your lecturer asks for the old way.

---

## Question Four — Implicit Intents (other apps do the work)

**Task:** One EditText + 4 buttons: open website, dial number, share text, email a fixed address.

```java
// 1. Website
String url = input();
if (!url.startsWith("http://") && !url.startsWith("https://")) url = "https://" + url;
startActivity(new Intent(Intent.ACTION_VIEW, Uri.parse(url)));

// 2. Dial
startActivity(new Intent(Intent.ACTION_DIAL, Uri.parse("tel:" + input())));

// 3. Share
Intent share = new Intent(Intent.ACTION_SEND);
share.setType("text/plain");
share.putExtra(Intent.EXTRA_TEXT, input());
startActivity(Intent.createChooser(share, "Share via"));

// 4. Email (fixed address)
Intent email = new Intent(Intent.ACTION_SENDTO, Uri.parse("mailto:"));
email.putExtra(Intent.EXTRA_EMAIL, new String[]{"cp313@example.com"});  // must be an ARRAY
email.putExtra(Intent.EXTRA_SUBJECT, "CP 313 Lab Work");
email.putExtra(Intent.EXTRA_TEXT, input());
startActivity(Intent.createChooser(email, "Send email"));
```

Memorise it as **action + data**:

| Button | Action | Data / extras |
|---|---|---|
| Website | `ACTION_VIEW` | `Uri.parse("https://...")` |
| Dial | `ACTION_DIAL` | `Uri.parse("tel:" + number)` |
| Share | `ACTION_SEND` | `setType("text/plain")` + `EXTRA_TEXT` |
| Email | `ACTION_SENDTO` | `Uri.parse("mailto:")` + `EXTRA_EMAIL` (array), `EXTRA_SUBJECT`, `EXTRA_TEXT` |

- `Uri.parse(...)` turns a String into a Uri. The prefix (`https:`, `tel:`, `mailto:`) tells Android which kind of app to use.
- `ACTION_DIAL` only opens the dialer with the number typed in, so it needs **no permission**. (`ACTION_CALL` calls directly and needs the `CALL_PHONE` permission.)
- The browser needs a full URL, so `"google.com"` gets `"https://"` added in front.
- `Intent.createChooser(...)` shows the "pick an app" sheet. It also avoids a crash when no app can handle the Intent (for example, no email app on the emulator).
- `ACTION_SENDTO` with `mailto:` means **only email apps** respond. `ACTION_SEND` would also offer WhatsApp, etc.

---

## Quick checklist before running

- [ ] Every Activity is in `AndroidManifest.xml`.
- [ ] Each `android:onClick="x"` has a matching `public void x(View v)`.
- [ ] Each `findViewById(R.id.y)` has a matching `android:id="@+id/y"`.
- [ ] `putExtra` and `get...Extra` use the **same keys**.

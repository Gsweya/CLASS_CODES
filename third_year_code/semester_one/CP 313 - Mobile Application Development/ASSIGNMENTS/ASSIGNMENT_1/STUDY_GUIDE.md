# CP 313 Lab Work — Study Guide (Questions 1–4)

All four apps use the **same simple pattern**, so you only have to memorise it once:

1. **Layout** = a vertical `LinearLayout` (views stack top to bottom).
2. **Button** = give it an id in the XML: `android:id="@+id/btnName"` (no `android:onClick`).
3. **Java** = find the button in `onCreate()` and attach a listener: `btnName.setOnClickListener(new View.OnClickListener() { ... })`.
4. **Every Activity** must be declared in `AndroidManifest.xml`.

---

## 0. The skeleton every Activity starts with

```java
public class MainActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);         // always first
        setContentView(R.layout.activity_main);     // show the XML layout

        Button btnMy = findViewById(R.id.btnMy);    // android:id="@+id/btnMy"

        btnMy.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                // what happens on click
            }
        });
    }
}
```

| Piece | Meaning |
|---|---|
| `extends AppCompatActivity` | This class is a screen. |
| `onCreate()` | Called once when the screen is created. Set up views here. |
| `setContentView(R.layout.x)` | Loads `res/layout/x.xml` as the screen. |
| `findViewById(R.id.y)` | Gets the Java object for the view with `android:id="@+id/y"`. |
| `setOnClickListener(new View.OnClickListener() { ... })` | Attaches a click listener to the button. Android calls its `onClick(View v)` on every tap. |
| `MainActivity.this` | Inside the listener, plain `this` means the listener object, so use `MainActivity.this` when you need the Activity (for an `Intent` or a `Toast`). |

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
// MainActivity (inside onCreate)
Button btnGo = findViewById(R.id.btnGo);
btnGo.setOnClickListener(new View.OnClickListener() {
    @Override
    public void onClick(View v) {
        Intent intent = new Intent(MainActivity.this, SecondActivity.class);
        startActivity(intent);
    }
});

// SecondActivity (inside onCreate)
Button btnBack = findViewById(R.id.btnBack);
btnBack.setOnClickListener(new View.OnClickListener() {
    @Override
    public void onClick(View v) {
        finish();
    }
});
```

- `new Intent(MainActivity.this, SecondActivity.class)` — "from this screen, to SecondActivity".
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
btnSubmit.setOnClickListener(new View.OnClickListener() {      // inside onCreate
    @Override
    public void onClick(View v) {
        String name   = etName.getText().toString().trim();
        String regNo  = etRegNo.getText().toString().trim();
        String course = spCourse.getSelectedItem().toString();

        if (name.isEmpty() || regNo.isEmpty() || spCourse.getSelectedItemPosition() == 0) {
            Toast.makeText(MainActivity.this, "Please fill in all fields", Toast.LENGTH_SHORT).show();
            return;                               // stop here, don't open the next screen
        }

        Intent intent = new Intent(MainActivity.this, DisplayActivity.class);
        intent.putExtra("name", name);
        intent.putExtra("regNo", regNo);
        intent.putExtra("course", course);
        startActivity(intent);
    }
});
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

**MainActivity — open the screen and wait for the answer:**

```java
// inside onCreate
btnChoose.setOnClickListener(new View.OnClickListener() {
    @Override
    public void onClick(View v) {
        Intent intent = new Intent(MainActivity.this, ColorActivity.class);
        startActivityForResult(intent, 1);          // NOT startActivity; 1 = request code
    }
});

// a separate method in MainActivity: runs when ColorActivity closes
@Override
protected void onActivityResult(int requestCode, int resultCode, Intent data) {
    super.onActivityResult(requestCode, resultCode, data);

    if (requestCode == 1 && resultCode == RESULT_OK) {
        tvColour.setText(data.getStringExtra("name"));
        tvColour.setBackgroundColor(data.getIntExtra("colour", Color.WHITE));
    }
}
```

**ColorActivity — send the answer and close:**

```java
// inside onCreate: one listener per button (btnGreen and btnBlue are the same with their colour)
btnRed.setOnClickListener(new View.OnClickListener() {
    @Override
    public void onClick(View v) {
        sendBack("Red", Color.RED);
    }
});

private void sendBack(String name, int colour) {
    Intent result = new Intent();          // no target: just a "parcel" for the data
    result.putExtra("name", name);
    result.putExtra("colour", colour);
    setResult(RESULT_OK, result);          // 1. attach the answer
    finish();                              // 2. close -> MainActivity's onActivityResult runs
}
```

- `startActivityForResult(intent, 1)` — opens the screen **and** asks for an answer. `1` is the **request code**: any number you choose, used to recognise the answer.
- `onActivityResult(requestCode, resultCode, data)` — Android calls it when the opened screen closes. `data` is the Intent that ColorActivity passed to `setResult`.
- `RESULT_OK` — the user picked a colour. If they press Back instead, the code is `RESULT_CANCELED` and nothing changes.
- `Color.RED` etc. are ready-made `int` colours. `getIntExtra(key, default)` needs a default value.

> `startActivityForResult` is marked **deprecated** (Android Studio strikes it through) but still works. The newer way is `registerForActivityResult(...)` with an `ActivityResultLauncher`; it does the same job with more code.

---

## Question Four — Implicit Intents (other apps do the work)

**Task:** One EditText + 4 buttons: open website, dial number, share text, email a fixed address.

Each block below sits inside that button's `onClick(View v)` (`btnWebsite`, `btnDial`, `btnShare`, `btnEmail`):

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
- [ ] Each button has an `android:id` and a `setOnClickListener(...)` in `onCreate()`.
- [ ] Each `findViewById(R.id.y)` has a matching `android:id="@+id/y"`.
- [ ] `putExtra` and `get...Extra` use the **same keys**.

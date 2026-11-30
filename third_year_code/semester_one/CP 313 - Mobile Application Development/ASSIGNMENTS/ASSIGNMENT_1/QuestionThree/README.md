# QuestionThree (CP 313, Assignment 1)

**Choose Colour** opens ColorActivity through an `ActivityResultLauncher`. Tapping Red, Green or Blue sends the colour name and value back with `setResult(RESULT_OK, ...)` + `finish()`, and MainActivity shows the name with that background colour.

Source: `app/src/main/java/com/example/questionthree/`. Layouts: `app/src/main/res/layout/`.
The code is explained step by step in [../STUDY_GUIDE.md](../STUDY_GUIDE.md).

## Opening it on another PC

1. In Android Studio, go to **File → Open** and select this `QuestionThree` folder (the one that contains `settings.gradle.kts`).
2. Wait for Gradle Sync to finish. The first sync needs internet. It downloads Gradle 9.6.0, the Android libraries and, if the PC doesn't have it yet, JDK 25 for the Gradle daemon.
3. Android Studio creates `local.properties` (the SDK location) on its own. If it asks for the SDK, install **Android SDK Platform 37** from the SDK Manager.
4. Choose an emulator or a phone and press **Run ▶**.

From a terminal: `./gradlew assembleDebug` (Linux/macOS) or `gradlew.bat assembleDebug` (Windows). Set `ANDROID_HOME` to the SDK path first if there is no `local.properties`.

## Requirements

- Android Studio with Android SDK 37 installed
- minSdk 24 (Android 7.0 or newer)
- AGP 9.5.3, Gradle 9.6.0 (from the included wrapper)

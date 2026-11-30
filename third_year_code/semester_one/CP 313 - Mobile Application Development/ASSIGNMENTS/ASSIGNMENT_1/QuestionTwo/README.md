# QuestionTwo (CP 313, Assignment 1)

A two-screen Android app in Java that sends form data between activities:

- **MainActivity** is a form with full name, registration number and a course `Spinner` filled from `R.array.courses`. Submit puts the values into an explicit `Intent` as extras and opens DisplayActivity.
- **DisplayActivity** defines the extra keys (`EXTRA_FULL_NAME`, `EXTRA_REG_NO`, `EXTRA_COURSE`) that both screens use.

> Work in progress: DisplayActivity does not read the extras or show them on screen yet.

Source: `app/src/main/java/com/example/questiontwo/`. Layouts: `app/src/main/res/layout/`.

## Opening it on another PC

1. In Android Studio, go to **File → Open** and select this `QuestionTwo` folder (the one that contains `settings.gradle.kts`).
2. Wait for Gradle Sync to finish. The first sync needs internet. It downloads Gradle 9.6.0, the Android libraries and, if the PC doesn't have it yet, JDK 25 for the Gradle daemon.
3. Android Studio creates `local.properties` (the SDK location) on its own. If it asks for the SDK, install **Android SDK Platform 37** from the SDK Manager.
4. Choose an emulator or a phone and press **Run ▶**.

From a terminal: `./gradlew assembleDebug` (Linux/macOS) or `gradlew.bat assembleDebug` (Windows). Set `ANDROID_HOME` to the SDK path first if there is no `local.properties`.

## Requirements

- Android Studio with Android SDK 37 installed
- minSdk 26 (Android 8.0 or newer)
- AGP 9.5.3, Gradle 9.6.0 (from the included wrapper)

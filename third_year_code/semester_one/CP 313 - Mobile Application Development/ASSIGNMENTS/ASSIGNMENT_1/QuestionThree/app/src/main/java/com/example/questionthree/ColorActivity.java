package com.example.questionthree;

import android.content.Intent;
import android.graphics.Color;
import android.os.Bundle;
import android.view.View;

import androidx.appcompat.app.AppCompatActivity;

public class ColorActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_color);
    }

    // One method for all three buttons (android:onClick="pickRed" etc.)
    public void pickRed(View v)   { sendBack("Red", Color.RED); }
    public void pickGreen(View v) { sendBack("Green", Color.GREEN); }
    public void pickBlue(View v)  { sendBack("Blue", Color.BLUE); }

    private void sendBack(String name, int colour) {
        Intent result = new Intent();
        result.putExtra("name", name);     // same keys MainActivity reads
        result.putExtra("colour", colour);
        setResult(RESULT_OK, result);      // 1. attach the answer
        finish();                          // 2. close -> MainActivity's launcher runs
    }
}

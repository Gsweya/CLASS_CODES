package com.example.questionthree;

import android.content.Intent;
import android.graphics.Color;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;

import androidx.appcompat.app.AppCompatActivity;

public class ColorActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_color);

        Button btnRed = findViewById(R.id.btnRed);
        Button btnGreen = findViewById(R.id.btnGreen);
        Button btnBlue = findViewById(R.id.btnBlue);

        // Each button has its own listener; all three call sendBack()
        btnRed.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                sendBack("Red", Color.RED);
            }
        });

        btnGreen.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                sendBack("Green", Color.GREEN);
            }
        });

        btnBlue.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                sendBack("Blue", Color.BLUE);
            }
        });
    }

    private void sendBack(String name, int colour) {
        Intent result = new Intent();
        result.putExtra("name", name);     // same keys MainActivity reads
        result.putExtra("colour", colour);
        setResult(RESULT_OK, result);      // 1. attach the answer
        finish();                          // 2. close -> MainActivity's onActivityResult runs
    }
}

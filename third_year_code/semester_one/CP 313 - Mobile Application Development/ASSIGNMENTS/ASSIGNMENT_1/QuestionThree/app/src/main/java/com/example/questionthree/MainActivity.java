package com.example.questionthree;

import android.content.Intent;
import android.graphics.Color;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;

public class MainActivity extends AppCompatActivity {

    TextView tvColour;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        tvColour = findViewById(R.id.tvColour);
        Button btnChoose = findViewById(R.id.btnChoose);

        // Open ColorActivity and wait for its answer (1 = our request code)
        btnChoose.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Intent intent = new Intent(MainActivity.this, ColorActivity.class);
                startActivityForResult(intent, 1);
            }
        });
    }

    // Runs when ColorActivity closes
    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);

        if (requestCode == 1 && resultCode == RESULT_OK) {
            tvColour.setText(data.getStringExtra("name"));
            tvColour.setBackgroundColor(data.getIntExtra("colour", Color.WHITE));
        }
    }
}

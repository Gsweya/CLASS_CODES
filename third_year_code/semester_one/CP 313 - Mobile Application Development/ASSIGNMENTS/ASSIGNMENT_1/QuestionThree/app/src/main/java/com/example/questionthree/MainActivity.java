package com.example.questionthree;

import android.content.Intent;
import android.graphics.Color;
import android.os.Bundle;
import android.view.View;
import android.widget.TextView;

import androidx.activity.result.ActivityResultLauncher;
import androidx.activity.result.contract.ActivityResultContracts;
import androidx.appcompat.app.AppCompatActivity;

public class MainActivity extends AppCompatActivity {

    TextView tvColour;

    // Opens ColorActivity and runs the code in { } when it closes with an answer
    ActivityResultLauncher<Intent> launcher = registerForActivityResult(
            new ActivityResultContracts.StartActivityForResult(),
            result -> {
                if (result.getResultCode() == RESULT_OK) {
                    Intent data = result.getData();
                    tvColour.setText(data.getStringExtra("name"));
                    tvColour.setBackgroundColor(data.getIntExtra("colour", Color.WHITE));
                }
            });

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);
        tvColour = findViewById(R.id.tvColour);
    }

    // Runs when "Choose Colour" is tapped (android:onClick="chooseColour")
    public void chooseColour(View v) {
        launcher.launch(new Intent(this, ColorActivity.class));
    }
}

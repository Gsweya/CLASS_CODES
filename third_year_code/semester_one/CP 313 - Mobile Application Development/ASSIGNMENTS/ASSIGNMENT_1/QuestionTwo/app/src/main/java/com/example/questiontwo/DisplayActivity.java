package com.example.questiontwo;

import android.os.Bundle;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;

public class DisplayActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_display);

        // Read the extras with the SAME keys MainActivity used
        String name = getIntent().getStringExtra("name");
        String regNo = getIntent().getStringExtra("regNo");
        String course = getIntent().getStringExtra("course");

        TextView tvDetails = findViewById(R.id.tvDetails);
        tvDetails.setText("Full Name: " + name
                + "\nReg No: " + regNo
                + "\nCourse: " + course);
    }
}

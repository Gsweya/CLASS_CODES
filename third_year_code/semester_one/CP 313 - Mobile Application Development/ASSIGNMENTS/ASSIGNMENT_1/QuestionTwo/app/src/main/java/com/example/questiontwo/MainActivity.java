package com.example.questiontwo;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Spinner;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

public class MainActivity extends AppCompatActivity {

    EditText etName, etRegNo;
    Spinner spCourse; // its items come from android:entries="@array/courses"
    Button btnSubmit;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        etName = findViewById(R.id.etName);
        etRegNo = findViewById(R.id.etRegNo);
        spCourse = findViewById(R.id.spCourse);
        btnSubmit = findViewById(R.id.btnSubmit);

        // Runs when Submit is tapped
        btnSubmit.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String name = etName.getText().toString().trim();
                String regNo = etRegNo.getText().toString().trim();
                String course = spCourse.getSelectedItem().toString();

                // 1. Validate: no empty field (item 0 of the Spinner is "Select a course")
                if (name.isEmpty() || regNo.isEmpty() || spCourse.getSelectedItemPosition() == 0) {
                    Toast.makeText(MainActivity.this, "Please fill in all fields", Toast.LENGTH_SHORT).show();
                    return;
                }

                // 2. Send the data to DisplayActivity as extras (key -> value)
                Intent intent = new Intent(MainActivity.this, DisplayActivity.class);
                intent.putExtra("name", name);
                intent.putExtra("regNo", regNo);
                intent.putExtra("course", course);
                startActivity(intent);
            }
        });
    }
}

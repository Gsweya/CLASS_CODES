package com.example.questiontwo;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Spinner;

import androidx.appcompat.app.AppCompatActivity;


public class MainActivity extends  AppCompatActivity {

    // Fields (not local variables) because also submitForm also needs them
    private EditText etFullName;
    private EditText etRegNo;
    private Spinner spCourse;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        etFullName = findViewById(R.id.etFullName);
        etRegNo = findViewById(R.id.etRegNo);
        spCourse = findViewById(R.id.spCourse);
        Button btnSubmit = findViewById(R.id.btnSubmit);

        // FIll the Spinner through an adapter
        // Data = R.array.courses
        // Views = Android built-in row layouts for a closed and open spinner
        ArrayAdapter<CharSequence> adapter = ArrayAdapter.createFromResource(
                this,
                R.array.courses,
                android.R.layout.simple_spinner_item);
        adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spCourse.setAdapter(adapter);

        // Anonymous inner class: its onClick() runs when Submit is tapped
        btnSubmit.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View view) {
                submitForm();

            }
        });
    }



    private void submitForm() {

        String fullName = etFullName.getText().toString().trim();
        String regNo = etRegNo.getText().toString().trim();

        String course = spCourse.getSelectedItem().toString();

        // SEND the data into the Intent as "extrs" (key -> value)
        Intent intent = new Intent(MainActivity.this, DisplayActivity.class);
        intent.putExtra(DisplayActivity.EXTRA_FULL_NAME, fullName);
        intent.putExtra(DisplayActivity.EXTRA_REG_NO, regNo);
        intent.putExtra(DisplayActivity.EXTRA_COURSE, course);
        startActivity(intent);


    }
}
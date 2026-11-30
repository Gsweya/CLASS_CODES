package com.example.questionone;

import android.os.Bundle;
import android.view.View;

import androidx.appcompat.app.AppCompatActivity;

public class SecondActivity extends AppCompatActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_second);
    }

    // Runs when Back is tapped (android:onClick="goBack" in activity_second.xml)
    public void goBack(View v) {
        finish(); // close this screen -> MainActivity shows again
    }
}

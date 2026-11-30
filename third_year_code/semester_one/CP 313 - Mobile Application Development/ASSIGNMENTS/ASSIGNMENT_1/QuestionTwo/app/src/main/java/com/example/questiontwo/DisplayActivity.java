package  com.example.questiontwo;


import android.os.Bundle;

import androidx.appcompat.app.AppCompatActivity;


public class DisplayActivity extends AppCompatActivity {

    // THE KEYS for the extras. Defined once here and used by BOTH activites,
    // so a type can never make the sender and receiver use different keys.

    public static final String EXTRA_FULL_NAME = "com.example.questiontwo.FULL_NAME";
    public static final String EXTRA_REG_NO = "com.example.questiontwo.REG_NO";
    public static final String EXTRA_COURSE = "com.example.questiontwo.COURSE";
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_display);
    }
}
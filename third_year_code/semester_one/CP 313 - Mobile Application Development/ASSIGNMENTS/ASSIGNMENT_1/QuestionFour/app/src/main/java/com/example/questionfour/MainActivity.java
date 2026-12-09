package com.example.questionfour;

import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;

import androidx.appcompat.app.AppCompatActivity;

public class MainActivity extends AppCompatActivity {

    EditText etInput;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);
        etInput = findViewById(R.id.etInput);

        Button btnWebsite = findViewById(R.id.btnWebsite);
        Button btnDial = findViewById(R.id.btnDial);
        Button btnShare = findViewById(R.id.btnShare);
        Button btnEmail = findViewById(R.id.btnEmail);

        // 1. Open a website: ACTION_VIEW + an http(s) Uri -> the browser opens it
        btnWebsite.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String url = input();
                if (!url.startsWith("http://") && !url.startsWith("https://")) {
                    url = "https://" + url; // "google.com" -> "https://google.com"
                }
                startActivity(new Intent(Intent.ACTION_VIEW, Uri.parse(url)));
            }
        });

        // 2. Dial a number: ACTION_DIAL + "tel:" Uri -> dialer opens with the number (no permission needed)
        btnDial.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                startActivity(new Intent(Intent.ACTION_DIAL, Uri.parse("tel:" + input())));
            }
        });

        // 3. Share text: ACTION_SEND + type "text/plain" -> user picks an app from the chooser
        btnShare.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Intent intent = new Intent(Intent.ACTION_SEND);
                intent.setType("text/plain");
                intent.putExtra(Intent.EXTRA_TEXT, input());
                startActivity(Intent.createChooser(intent, "Share via"));
            }
        });

        // 4. Send an email to a FIXED address: ACTION_SENDTO + "mailto:" -> only email apps answer
        btnEmail.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Intent intent = new Intent(Intent.ACTION_SENDTO, Uri.parse("mailto:"));
                intent.putExtra(Intent.EXTRA_EMAIL, new String[]{"cp313@example.com"});
                intent.putExtra(Intent.EXTRA_SUBJECT, "CP 313 Lab Work");
                intent.putExtra(Intent.EXTRA_TEXT, input());
                startActivity(Intent.createChooser(intent, "Send email"));
            }
        });
    }

    // Small helper: the text currently typed in the EditText
    private String input() {
        return etInput.getText().toString().trim();
    }
}

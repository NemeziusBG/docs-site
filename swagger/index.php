<?php


if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Decode the token from base64 to get the JSON structure
    $decoded_token = json_decode(base64_decode($token), true);

    // Check if the token has the required fields
    if (isset($decoded_token['data'], $decoded_token['key'], $decoded_token['iv'])) {
        // Extract encrypted data, key, and IV from the decoded token
        $encrypted_data = $decoded_token['data'];
        $encryption_key = base64_decode($decoded_token['key']);
        $iv = base64_decode($decoded_token['iv']);

        // Define the cipher
        $cipher = "aes-256-cbc";

        // Decrypt
        $decrypted_data = openssl_decrypt($encrypted_data, $cipher, $encryption_key, 0, $iv);



        if ($decrypted_data !== false) {
            $data = json_decode($decrypted_data, true);

            if ($data && isset($data['date'])) {
                // Parse the date from the decrypted data
                $token_date = new DateTime($data['date']);

                $current_date = new DateTime();

                $date_difference = $current_date->diff($token_date)->days;

                if ($date_difference <= 2) {
                    // Token is valid, load the HTML content
                    ?>

                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>NeoCurrency Raw Codes API</title>
                        <link rel="stylesheet" type="text/css" href="https://unpkg.com/swagger-ui-dist/swagger-ui.css" />
                        <style>
                            body {
                                margin: 0;
                                padding: 0;
                            }
                        </style>
                    </head>
                    <body>

                    <div id="swagger-ui"></div>

                    <script src="https://unpkg.com/swagger-ui-dist/swagger-ui-bundle.js"></script>
                    <script src="https://unpkg.com/swagger-ui-dist/swagger-ui-standalone-preset.js"></script>
                    <script>
                        window.onload = () => {
                            const ui = SwaggerUIBundle({
                                url: '../openapi.json',
                                dom_id: '#swagger-ui',
                                presets: [
                                    SwaggerUIBundle.presets.apis,
                                    SwaggerUIStandalonePreset
                                ],
                                layout: "StandaloneLayout"
                            });
                        };
                    </script>
                    </body>
                    </html>

                    <?php
                } else {
                    echo "Token is expired.";
                }
            } else {
                echo "Invalid token format or JSON decoding failed.";
            }
        } else {
            echo "Decryption failed.";
        }
    } else {
        echo "Invalid token structure.";
    }
} else {
    echo "No token provided.";
}

?>
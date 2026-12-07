ADES sustainability challenge (SOG 2026) - hosting notes

1. Upload index.html and save-feedback.php to the same folder on a public HTTPS web address, for example https://adesgroup.com/sog/
2. The server needs PHP (any version 7.4 or newer). No database is needed.
3. Each time a visitor presses "Send my feedback", save-feedback.php adds one row to:
      feedback-data/feedback.csv   (created automatically next to save-feedback.php)
   The folder must be writable by the web server.
4. The CSV opens in Excel, Arabic included. Columns: time received, time submitted, language, name, company, rating (1-5), pillar, comment, game choices, credits used, reference.
5. Keep the data private:
   - Apache: a .htaccess file blocking public access is created in feedback-data automatically.
   - IIS or Nginx: please block public web access to the feedback-data folder yourselves, or move the CSV location outside the web root (edit the $dir line in save-feedback.php).
6. If the server cannot run PHP, open index.html, find  submitUrl: "save-feedback.php"  near the top of the script, and replace it with the address of your own endpoint. It receives a JSON body by POST.
7. Please send back the final public link so the QR code can be made from it.

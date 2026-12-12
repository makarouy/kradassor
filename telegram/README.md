# Telegram auto-posting (t.me/kradassor)

`queue.json` is the posting schedule. The cPanel server checks it every 5 minutes (cron) and posts each item once, when its time has come.

```json
[
  {
    "id": "2026-12-13-launch",                 // unique, never reuse
    "at": "2026-12-13T19:00:00+07:00",         // Cambodia time
    "text": "<b>Bold</b> text, HTML allowed",  // caption max 1024 chars with media, 4096 without
    "photo": "telegram/media/launch.jpg",       // or "video": "telegram/media/x.mp4" (max 50 MB), or neither
    "buttons": [[{"text": "🌐 kradassor.com", "url": "https://kradassor.com"}]]   // optional; default = telegram/buttons.json, false = none
  }
]
```

- Items more than 6 hours late are skipped, not posted.
- Sent items are recorded on the server in `~/kradassor_data/tg_sent.json`; the log is `~/kradassor_data/tg_log.txt`.
- The bot token is only on the server: `~/kradassor_data/tg.json` → `{"token":"…","chat":"@kradassor"}`. Never commit it.

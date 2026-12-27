After the package is installed, populate the MODX system setting
`logrequest.trigger` with a request parameter key (or comma-separated list of
keys) to be logged. Install the widget(s) in the dashboard to display the logged
key values.

!!! warning "Don't log passwords and other sensitive data"

    If a request contains one of the trigger keys, by default **all** parameters of that
    request are saved in plain text in the database, including the fields of a
    submitted form (POST). Passwords and other sensitive data should not be
    logged. Restrict the saved parameters with the system setting
    `logrequest.request_keys`, and don't use a trigger key whose value can
    contain such data.

## Widgets

LogRequest contains two dashboard widgets to display the logged data:

### LogRequest Log

This widget displays the logged requests by date/time

![LogRequest Log Widget](img/logrequest-log.jpg)

### LogRequest Rank

This widget displays the logged requests by rank

![LogRequest Rank Widget](img/logrequest-rank.jpg)

## Archive

If the system setting `logrequest.archive_days` is greater than 0, log entries
older than this number of days are moved into the table `logrequest_archive`.
It contains one row per request key, value and period with the fields `key`,
`value`, `period`, `count`, `startdate` and `enddate`. The other request
parameters of the archived entries are deleted.

The system setting `logrequest.archive_period` defines the period: `week`
(starting on monday), `month`, `year` or `total`. `startdate` and `enddate` are
the start and the end of the period. With `total` there is one row per key and
value, and they contain the date of the first and the last request. A changed
period is only used for entries that are archived afterwards.

The archive runs once a day, triggered by a page request. The rank widget counts
the archived requests too, the log widget only shows the entries that are not
archived yet.

## System Settings

LogRequest uses the following system settings in the namespace `logrequest`:

| Key                       | Name                | Description                                                                                                                                       | Default |
|---------------------------|---------------------|---------------------------------------------------------------------------------------------------------------------------------------------------|---------|
| logrequest.archive_days   | Archive After Days  | Log entries older than this number of days are moved into the archive. 0 disables the archive.                                                    | 0       |
| logrequest.archive_period | Archive Period      | The archived entries are summarized per `week`, `month`, `year` or `total`.                                                                       | month   |
| logrequest.debug          | Debug               | Load the uncompressed scripts and styles of the widgets (development).                                                                            | No      |
| logrequest.request_keys   | Logged Request Keys | Comma-separated list of request keys that are saved with a logged request. The trigger keys are always saved. If empty, all parameters are saved. | -       |
| logrequest.trigger        | Request Trigger     | Comma-separated list of request keys that triggers the request logging.                                                                           | -       |

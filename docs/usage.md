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

## System Settings

LogRequest uses the following system settings in the namespace `logrequest`:

| Key                     | Name                | Description                                                                                                                                       | Default |
|-------------------------|---------------------|---------------------------------------------------------------------------------------------------------------------------------------------------|---------|
| logrequest.debug        | Debug               | Load the uncompressed scripts and styles of the widgets (development).                                                                            | No      |
| logrequest.request_keys | Logged Request Keys | Comma-separated list of request keys that are saved with a logged request. The trigger keys are always saved. If empty, all parameters are saved. | -       |
| logrequest.trigger      | Request Trigger     | Comma-separated list of request keys that triggers the request logging.                                                                           | -       |

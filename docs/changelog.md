---
title: Changelog
hide: 
    - toc
---

!!! warning "Important changes in 1.2.0"

    * By default, **all** parameters of a request with a trigger key are still saved
      in plain text, including form fields such as passwords. Set the system setting
      `logrequest.request_keys` to restrict this.
    * Data that is already logged stays until you delete it or it is archived.
    * The archive is disabled by default. If you enable it with
      `logrequest.archive_days`, the archived log entries are deleted permanently.
    * The upgrade adds indexes to the log table. On a large table it can take longer.

--8<-- "components/logrequest/docs/changelog.md"

# SmartEnquiry – Installation and Setup Guide

## 1. Prerequisites

Before installing SmartEnquiry, ensure you have:

- A working n8n instance
- A WordPress website
- Divi with the Contact Form module
- PHP
- An active OpenAI API account
- A Google account
- Google Sheets and Gmail API credentials
- An HTTPS-enabled n8n domain
- WordPress administrator access

Docker and Caddy can be used for self-hosted n8n deployment.

## 2. Import the n8n Workflow

1. Download `workflows/smartenquiry-workflow.json`.
2. Log into your n8n instance.
3. Create a new workflow.
4. Select Import from File.
5. Upload the workflow JSON.
6. Save the workflow.

The exported workflow is sanitised and inactive by default.

## 3. Configure Credentials

Create or connect the following credentials in n8n:

| Credential | Purpose |
|---|---|
| Header Auth | Secure webhook communication |
| OpenAI API | AI lead qualification |
| Google Sheets OAuth2 | CRM operations |
| Gmail OAuth2 | Notifications and customer replies |

Use the following header name:

`x-smartenquiry-key`

Generate a strong random secret key and store it securely.

Never commit credentials or secret keys to GitHub.

## 4. Configure Google Sheets CRM

Create a spreadsheet named:

SmartEnquiry - AI Lead Management CRM

Create a worksheet named:

Leads

Add the following column headers in the first row:

- lead_id
- received_at
- name
- email
- phone
- company
- service
- budget
- message
- source
- lead_classification
- lead_score
- service_category
- summary
- reason
- recommended_action
- reply_draft
- status
- approval_status
- last_updated

Open all six Google Sheets nodes in n8n.

Replace the placeholder spreadsheet ID, select the Leads worksheet and verify the column mappings.

## 5. Configure OpenAI

Open the OpenAI Chat Model node.

Select your OpenAI API credential.

The workflow uses:

- Model: gpt-4.1-mini
- Temperature: 0.2
- Maximum tokens: 1500

Review the AI Lead Qualification prompt and customise the business services and email signature.

Ensure your API key remains valid and your API account has sufficient usage capacity.

## 6. Configure Gmail

Connect your Gmail OAuth2 credential to all Gmail nodes.

Replace `admin@example.com` with your administrator email address in:

- Send HOT Lead Notification
- Send WARM Lead Notification
- Send Fallback Notification
- Request Human Approval

During testing, configure Send Approved Customer Reply to use an email address you own.

Only enable dynamic customer recipients after successful approval testing.

## 7. Install the WordPress Plugin

Download:

`wordpress-plugin/smart-enquiry-n8n.php`

Create the following directory on your WordPress server:

`wp-content/plugins/smart-enquiry-n8n/`

Upload the PHP file into this directory.

Navigate to:

WordPress Dashboard → Plugins → Installed Plugins

Activate SmartEnquiry - Divi n8n Integration.

## 8. Configure WordPress

Add the following constants to your existing wp-config.php file before WordPress loads wp-settings.php.

```php
define(
    'SMARTENQUIRY_WEBHOOK_URL',
    'https://n8n.example.com/webhook-test/smart-enquiry-v2'
);

define(
    'SMARTENQUIRY_WEBHOOK_KEY',
    'REPLACE_WITH_YOUR_SECRET_KEY'
);

define(
    'SMARTENQUIRY_FORM_ID',
    'REPLACE_WITH_ACTUAL_DIVI_FORM_ID'
);

define(
    'SMARTENQUIRY_ALLOW_PUBLIC',
    false
);
```

The webhook secret must match the n8n Header Auth credential.

The form ID must match the contact_form_id returned by the Divi submission hook. Depending on the Divi version, this may be a generated module ID rather than a manually assigned CSS ID.

Do not upload wp-config.php to GitHub.

## 9. Configure the Divi Contact Form

Create a Divi Contact Form with the following field IDs:

| Field | Field ID |
|---|---|
| Full Name | name |
| Email Address | email |
| Phone Number | phone |
| Company Name | company |
| Required Service | service |
| Estimated Budget | budget |
| Project Requirements | message |

Configure name, email, service and message as required fields.

Enable and test Divi spam protection.

## 10. Test the Integration

1. Open the Receive Website Enquiry webhook node.
2. Click Listen for test event.
3. Submit the Divi form while logged in as an administrator.
4. Verify that n8n receives the enquiry.
5. Confirm AI lead classification.
6. Check the Google Sheets CRM.
7. Verify the Gmail notification.
8. Test approval and rejection.

Use fictional customer details and email addresses you control.

## 11. Configure Production Webhook

After completing the initial tests, save and publish the n8n workflow.

Replace the Test Webhook URL in wp-config.php with the Production URL.

```php
define(
    'SMARTENQUIRY_WEBHOOK_URL',
    'https://n8n.example.com/webhook/smart-enquiry-v2'
);
```

Replace the existing constant rather than adding a duplicate definition.

The published workflow can now receive requests automatically.

## 12. Enable Controlled Public Testing

After verifying authentication, form validation and spam protection, change the existing public submission setting to:

```php
define('SMARTENQUIRY_ALLOW_PUBLIC', true);
```

Test the contact form using an Incognito browser.

Restore restricted access after testing if additional production security controls have not been implemented.

## 13. Troubleshooting

| Problem | Possible solution |
|---|---|
| HTTP 403 | Verify the webhook secret and access settings |
| HTTP 404 | Check the webhook URL and registration |
| HTTP 500 | Inspect n8n execution errors and server logs |
| OpenAI authorisation failed | Check API key validity and permissions |
| Google Sheets authorisation failed | Reconnect the OAuth credential |
| No webhook execution | Verify the Divi hook, form ID and user permissions |
| No COLD lead notification | Expected workflow behaviour |
| No automatic execution | Verify the production URL and published workflow |

## 14. Security and Maintenance

- Use HTTPS for all webhook communication.
- Keep API keys and OAuth credentials private.
- Rotate exposed or expired credentials.
- Restrict access to n8n and Google Sheets.
- Monitor workflow failures.
- Maintain regular backups.
- Review AI-generated replies before approval.
- Avoid exposing customer information in execution logs and screenshots.

## 15. Known Limitations

SmartEnquiry is a working automation prototype.

Further improvements are recommended before unrestricted commercial deployment:

- Advanced rate limiting
- Duplicate submission prevention
- Transactional reply protection
- Credential health monitoring
- Automated retry and recovery
- Customer data retention policies
- Dedicated workflow error handling

The CRM lookup currently returns the first matching record. This limits detection of duplicate lead IDs.

The portable GitHub version requires local configuration and integration testing before deployment.


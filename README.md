# SmartEnquiry – AI-Powered Website Enquiry Management System

An AI-powered business process automation system that integrates WordPress, PHP, n8n, OpenAI, Google Sheets and Gmail to automate website enquiry management.

## Project Overview

SmartEnquiry helps businesses capture, qualify, prioritise and manage website enquiries automatically while maintaining human control over customer communications.

The system integrates a WordPress Divi Contact Form with a self-hosted n8n workflow through a custom PHP plugin and an authenticated REST API webhook.

## Business Problem

Businesses often receive website enquiries that require manual review, classification, data entry and follow-up.

This can result in:

- Delayed customer responses
- Missed business opportunities
- Repetitive administrative work
- Inconsistent lead qualification
- Poor enquiry tracking

SmartEnquiry demonstrates how AI and workflow automation can address these challenges.

## Key Features

- Real-time website enquiry processing
- Custom WordPress Divi integration plugin
- Authenticated n8n webhook
- AI-powered lead qualification and scoring
- HOT, WARM and COLD lead classification
- Automated Google Sheets CRM integration
- Personalised AI-generated email drafts
- Automated administrator notifications
- Human-in-the-loop email approval
- Approval rejection and timeout handling
- Dynamic customer email responses
- CRM status tracking
- Automatic workflow execution

## System Architecture

```mermaid
flowchart TD
    A[WordPress Divi Contact Form] --> B[Custom PHP Plugin]
    B --> C[Authenticated n8n Webhook]
    C --> D[Data Normalisation and Validation]
    D --> E[OpenAI Lead Qualification]
    E --> F[Google Sheets CRM]
    F --> G{Lead Classification}
    G -->|HOT| H[Gmail Notification]
    G -->|WARM| H
    G -->|COLD| I[Store Lead Only]
    H --> J{Human Approval}
    J -->|Approved| K[Send Customer Reply]
    J -->|Rejected| L[Update CRM as Rejected]
    J -->|Expired| M[Update CRM as Expired]
    K --> N[Update CRM as Replied]
```

## Technology Stack

| Technology | Purpose |
|---|---|
| n8n | Workflow automation |
| OpenAI | AI lead qualification and reply generation |
| PHP | Custom WordPress integration |
| WordPress | Website platform |
| Divi | Customer enquiry form |
| Google Sheets | Lightweight CRM |
| Gmail | Notifications and customer communication |
| REST API | System integration |
| JSON | Structured data exchange |
| OAuth 2.0 | Google service authentication |
| Docker | n8n container deployment |
| Caddy | HTTPS reverse proxy |
| DigitalOcean | Self-hosted n8n infrastructure |
| AWS Lightsail | WordPress hosting |

## Lead Qualification

| Lead Type | Score | Action |
|---|---|---|
| HOT | 75–100 | Prioritise and request reply approval |
| WARM | 40–74 | Notify administrator and request approval |
| COLD | 0–39 | Store in CRM for future reference |

## Security and Reliability

- Header-based webhook authentication
- HTTPS communication
- Divi nonce validation
- Specific form identification
- Required field validation
- Server-side credential configuration
- Human approval before AI-generated replies
- CRM status checks before sending replies
- Sensitive credentials excluded from source control

## Testing

The prototype was tested for:

- HOT, WARM and COLD lead classification
- WordPress-to-n8n communication
- Webhook authentication
- Google Sheets CRM integration
- Gmail notifications
- Approval and rejection
- Approval timeout
- Public visitor submissions
- Automatic production webhook execution

## Technical Challenges Resolved

During development, several practical integration issues were investigated and resolved:

- Webhook authentication failures
- HTTP 403, 404 and 500 errors
- Reverse proxy configuration
- Docker persistent storage and backups
- Divi generated form ID mismatch
- Expired OpenAI API credentials
- Google OAuth reconnection
- Test and production webhook configuration

## Business Benefits

- Reduced manual enquiry processing
- Faster lead qualification
- Improved customer response workflows
- Centralised enquiry management
- Consistent lead prioritisation
- Human oversight of AI-generated communication

## Repository Structure

```text
smartenquiry-ai-lead-management-n8n/
├── README.md
├── LICENSE
├── .gitignore
├── workflows/
├── wordpress-plugin/
├── docs/
└── assets/
```

## Future Improvements

- Advanced rate limiting
- Stronger duplicate submission prevention
- Automated credential health monitoring
- Persistent retry and recovery mechanisms
- Integration with Zoho CRM or HubSpot
- WhatsApp business integration
- Customer enquiry analytics dashboard
- Customer data retention and privacy controls

## Project Status

Working end-to-end prototype with production webhook connectivity.

Further security hardening, reliability improvements and operational monitoring are recommended before unrestricted commercial deployment.
![SmartEnquiry System Architecture](assets/architecture.png)
## Author

Jayantha Kumara

Auckland, New Zealand

Web Developer | PHP Developer | Technical SEO Specialist | AI Automation

- Website: https://ssejayantha.com
- GitHub: https://github.com/ssejayantha

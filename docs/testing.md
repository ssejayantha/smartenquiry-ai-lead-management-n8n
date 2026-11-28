# SmartEnquiry – Testing and Validation

## 1. Testing Objective

The objective of testing was to verify that SmartEnquiry
can automatically capture, validate, classify and manage
website enquiries while maintaining human control over
AI-generated customer communications.

## 2. Testing Environment

| Component | Environment |
|---|---|
| Website | WordPress with Divi |
| Website hosting | AWS Lightsail |
| Automation | Self-hosted n8n |
| Automation hosting | DigitalOcean |
| Deployment | Docker |
| Reverse proxy | Caddy |
| AI model | OpenAI GPT-4.1 Mini |
| CRM | Google Sheets |
| Email | Gmail |
| API testing | Windows PowerShell |
| Browser testing | Normal and Incognito sessions |

## 3. Functional Testing

| Test ID | Test Scenario | Expected Result | Result |
|---|---|---|---|
| TC01 | Valid website enquiry | Workflow triggered | Pass |
| TC02 | HOT lead | CRM record, notification and approval request | Pass |
| TC03 | WARM lead | CRM record, notification and approval request | Pass |
| TC04 | COLD lead | CRM record without notification | Pass |
| TC05 | Approve customer reply | Customer email sent | Pass |
| TC06 | Reject customer reply | No customer reply sent | Pass |
| TC07 | Approval timeout | Approval expires without sending a reply | Pass |
| TC08 | Invalid webhook secret | Request rejected | Pass |
| TC09 | Invalid enquiry data | Enquiry rejected by validation | Pass |
| TC10 | Unexpected classification | Administrator warning | Pass |
| TC11 | Previously replied lead | Reply eligibility check blocks sending | Pass |
| TC12 | WordPress HTTP connection | Authenticated request accepted | Pass |
| TC13 | Divi form integration | Form data received by n8n | Pass |
| TC14 | Production webhook | Automatic workflow execution | Pass |
| TC15 | Public visitor submission | Form works without WordPress login | Pass |
| TC16 | Dynamic customer recipient | Reply delivered to submitted email | Pass |
| TC17 | Customer email formatting | n8n attribution removed | Pass |

Results are based on development and manual integration
testing. The sanitised GitHub version requires separate
testing after installation.

## 4. Lead Classification Test Cases

### HOT Lead

Example:

"We need a new corporate website with SEO and CRM
integration. Our NZD 15,000 budget is approved and
we are ready to start this week."

Expected:

- HOT classification
- Score between 75 and 100
- CRM record created
- Priority notification
- Human approval requested

### WARM Lead

Example:

"We are considering developing a new website and
would like to understand the available options and costs."

Expected:

- WARM classification
- Score between 40 and 74
- CRM record created
- Standard notification
- Human approval requested

### COLD Lead

Example:

"I am just browsing and do not currently have any
website development requirements."

Expected:

- COLD classification
- Score between 0 and 39
- CRM record created
- No automatic customer reply
- No lead notification

AI classifications may vary depending on the context
and interpretation of the enquiry.

## 5. Human Approval Testing

The workflow was tested to verify:

- Customer replies require human approval.
- Rejected replies are not sent.
- Expired approvals do not send customer replies.
- Approved replies use the submitted email address.
- CRM approval and reply statuses are updated.

## 6. Technical Troubleshooting

### Webhook Authentication

Problem:

HTTP 403 Forbidden responses.

Resolution:

Verified header forwarding, corrected credential
configuration and tested valid and invalid secret keys.

### Webhook Registration

Problem:

HTTP 404 responses when using the test webhook.

Resolution:

Started the test listener before submitting requests
and configured the production webhook for automatic
execution.

### HTTP 500 Internal Server Error

Problem:

The original webhook failed while an independent
diagnostic webhook worked.

Resolution:

Created and tested a replacement webhook node,
then connected it to the existing workflow.

The replacement resolved the observed failure.
The precise cause of the original error was not confirmed.

### Reverse Proxy Configuration

Problem:

Express rate-limiting warnings related to forwarded
HTTP headers.

Resolution:

Configured N8N_PROXY_HOPS=1 for the Caddy reverse proxy.
Backed up persistent n8n data before recreating
the Docker container.

### Divi Form Integration

Problem:

The custom plugin did not process the submitted form.

Root cause:

Divi returned a generated module ID instead of the
expected manually assigned CSS ID.

Resolution:

Updated the form identification condition using
the observed Divi module ID.

### Public Visitor Access

Problem:

The automation worked for WordPress administrators
but not for unauthenticated visitors.

Resolution:

Identified the administrator-only development
restriction and enabled public submissions for
controlled testing.

### OpenAI Credential Expiration

Problem:

AI Lead Qualification failed with an authorisation error.

Resolution:

Identified the expired API key and replaced it
with a valid credential.

### Google Sheets OAuth Failure

Problem:

Google Sheets could not refresh its access token.

Resolution:

Reconnected the Google OAuth credential and
verified successful CRM operations.

## 7. Security Testing

Implemented and tested controls include:

- HTTPS webhook communication
- Header-based authentication
- Required field validation
- Divi nonce verification
- Specific form identification
- Human approval before customer replies
- CRM status checks before sending replies

## 8. Known Testing Limitations

The following require further implementation
or verification before unrestricted deployment:

- Concurrent submission handling
- Advanced rate limiting
- Comprehensive duplicate submission prevention
- Duplicate CRM record detection
- Transactional email delivery protection
- Credential failure recovery
- Automated retry mechanisms
- Load and performance testing
- Customer data retention and privacy controls

## 9. Conclusion

SmartEnquiry successfully demonstrated end-to-end
website enquiry automation, AI-powered lead
classification, CRM integration and human-controlled
customer communication.

The project also provided practical experience
in API troubleshooting, credential management,
WordPress integration, Docker configuration and
workflow reliability.

Project status: Working end-to-end prototype.

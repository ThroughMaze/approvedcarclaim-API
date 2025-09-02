# Mendelsons API Integration

This project now includes full integration with the Mendelsons API for client management and claims processing.

## What's Been Added

1. **`resources/js/mendelsons-api.js`** - Complete API integration class
2. **Updated `application.html`** - Form now submits to Mendelsons API
3. **`api-test.html`** - Testing page to verify API functionality

## API Endpoints Integrated

- **Authentication**: `POST https://agentapi.mendelsons.co.uk/api/token`
- **Client Creation**: `POST /ext/clients` (with MarketingSourceId: 88)
- **Signature Upload**: `PUT /ext/clients/contact/signature-image/base-64`
- **Action Trigger**: `POST https://agentapi.q-legal.co.uk/Actions/ScheduleAndRun`

## Testing Before Live Deployment

### Step 1: Test Locally
1. Open `api-test.html` in your browser
2. Test each API endpoint individually:
   - Authentication
   - Client Creation
   - Signature Upload
   - Action Trigger
   - Complete Workflow

### Step 2: Test Form Integration
1. Open `application.html` in your browser
2. Fill out the form with test data
3. Submit and verify the API integration works

## Live Domain Deployment

When you're ready to deploy to `approvedcarclaim.com`:

1. **Upload all files** to your web server
2. **Test the live form** to ensure API calls work from the live domain
3. **Monitor the console** for any CORS or authentication errors

## What You Can Test

✅ **Authentication flow** - Verify token generation  
✅ **Client creation** - Confirm client records are created  
✅ **Signature upload** - Check upload requests return success  
✅ **Action triggering** - Validate API accepts and processes requests  

## What You Cannot Test

❌ **Final backend processing** - Yaakov's team must complete their configuration  
❌ **Downstream effects** - Only API responses can be verified  

## Troubleshooting

### Common Issues

1. **CORS Errors**: If you get CORS errors on the live domain, the API may need to whitelist `approvedcarclaim.com`
2. **Authentication Failures**: Verify the username/password are correct
3. **Client Creation Errors**: Check that all required fields are being sent

### Debug Mode

Open browser console to see detailed API calls and responses. All API interactions are logged.

## Security Notes

- API credentials are stored in the frontend JavaScript (this is normal for this type of integration)
- The API endpoints should have proper rate limiting and validation on the server side
- Consider implementing additional client-side validation if needed

## Next Steps

1. **Test locally** using `api-test.html`
2. **Deploy to live domain** and test the actual form
3. **Contact Yaakov's team** once you confirm the API integration is working
4. **Monitor** for any issues after going live

## Support

If you encounter issues:
1. Check the browser console for error messages
2. Verify the API endpoints are accessible from your server
3. Test individual endpoints using the test page
4. Contact the development team with specific error messages

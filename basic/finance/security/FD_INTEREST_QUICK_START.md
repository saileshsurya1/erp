# FD Interest Tracking - Quick Start Guide

## For End Users

### What's New?

When cancelling or encashing an FD (Fixed Deposit), you can now record the **interest received** and optionally track the **payment reference** (cheque/bank transfer number).

---

## How to Use

### Step 1: Navigate to FD Record
1. Go to Finance > Security > Fixed Deposits
2. Click on an FD record to view details
3. Look for the **Cancel** or **Encashed** buttons

### Step 2: Click Cancel or Encash Button
Two new buttons available:
- **Cancel**: For cancelling the FD early
- **Encashed**: For encashing the matured FD

### Step 3: Fill in the Enhanced Form

#### For Cancellation:
```
┌─────────────────────────────────────────────┐
│ FD Principal Amount: ₹100,000.00 (auto)    │
│                                             │
│ Interest Received: [_____] *Required       │
│                                             │
│ Total Cancellation: ₹105,000.00 (auto)    │
│                                             │
│ Payment Reference: [Cheque/Bank Ref]      │
│                                             │
│ Reason: [Reason for cancellation]  *Req   │
│                                             │
│  [Submit & Cancel] [Close]                 │
└─────────────────────────────────────────────┘
```

#### For Encashment:
```
┌─────────────────────────────────────────────┐
│ FD Principal Amount: ₹100,000.00 (auto)    │
│                                             │
│ Interest Received: [_____] *Required       │
│                                             │
│ Total Encashment: ₹105,000.00 (auto)      │
│                                             │
│ Payment Reference: [Cheque/Bank Ref]      │
│                                             │
│ Reason: [Reason for encashment]  *Req     │
│                                             │
│  [Submit & Encash] [Close]                │
└─────────────────────────────────────────────┘
```

### Step 4: Enter Interest Amount
- Enter the amount of interest received (e.g., 5000.00)
- The **Total Amount** field auto-updates to principal + interest
- Field automatically formats to 2 decimal places

### Step 5: (Optional) Enter Payment Reference
- If you received a cheque: Enter cheque number (e.g., CHQ-2026-001234)
- If bank transfer: Enter transaction reference (e.g., TXN-2026-99999)
- This helps track the payment for audit purposes

### Step 6: Enter Reason
- Explain why you're cancelling or encashing
- Example: "Early cancellation due to project completion"
- Required field - cannot submit without this

### Step 7: Submit
- Click **"Submit & Cancel FD"** or **"Submit & Encash FD"** button
- System processes the request
- You'll receive a success/error message
- Notification sent to approvers

---

## Key Points to Remember

✓ **Interest is Required**: You must enter an interest amount
✓ **Auto-Calculation**: Total amount = Principal + Interest (automatic)
✓ **Payment Reference is Optional**: But recommended for audit trail
✓ **Reason is Required**: Always provide a business reason
✓ **Decimal Format**: Interest amounts should be like 5000.00

---

## Examples

### Example 1: FD Cancellation
```
Principal: ₹100,000.00
Interest Received: 5,000.00
Total: ₹105,000.00
Payment Reference: CHQ-20260624-001
Reason: Early maturity for project capital needs
```

### Example 2: FD Encashment at Maturity
```
Principal: ₹50,000.00
Interest Received: 2,750.00
Total: ₹52,750.00
Payment Reference: NEFT-20260624-12345
Reason: FD matured on due date
```

### Example 3: No Payment Reference Available
```
Principal: ₹75,000.00
Interest Received: 4,125.50
Total: ₹79,125.50
Payment Reference: [Leave blank if you don't have one]
Reason: Partial withdrawal for working capital
```

---

## What Happens Next?

After you submit:

1. **Recording**
   - Interest amount is recorded in the system
   - FD status is updated to "Cancelled" or "Encashed"

2. **Notification**
   - Approvers receive notification with details:
     - FD Number
     - Principal Amount
     - Interest Received
     - Your name and timestamp

3. **Tracking**
   - Payment reference is saved for audit trail
   - Interest is linked to the FD record
   - All information is retrievable for reports

4. **Reports**
   - Information becomes available in FD interest reports
   - Can be used for reconciliation
   - Useful for financial reporting

---

## FAQs

### Q: Do I have to enter interest?
**A**: Yes, the Interest Received field is required. If no interest was received, enter 0.00.

### Q: What if I don't have a payment reference?
**A**: The Payment Reference field is optional. Leave it blank if you don't have one. But it's recommended to fill if available.

### Q: Can I edit the principal amount?
**A**: No, the principal amount is read-only. It comes from the FD record.

### Q: Does the total update automatically?
**A**: Yes! When you enter interest, the Total Amount field automatically calculates principal + interest.

### Q: What if I make a mistake?
**A**: Contact your administrator. The recorded data can be reviewed and corrected if needed.

### Q: Can I cancel a cancellation?
**A**: No, once submitted, the FD status is final. Contact administrator if correction needed.

---

## Common Issues & Solutions

### Issue: "Interest Received" field won't accept input
**Solution**: Make sure you're clicking in the white input box and entering a number

### Issue: Total amount not updating
**Solution**: Enter the interest amount and click outside the field or press Tab to trigger calculation

### Issue: "Reason" field shows as blank
**Solution**: Click in the text area and type your reason

### Issue: Form won't submit
**Solution**: 
- Check that Interest Received is filled
- Check that Reason is filled
- Make sure amounts are valid numbers
- Try refreshing the page

---

## Tips for Best Practices

1. **Always provide a clear reason** - Helps with audit trail and compliance
2. **Include cheque/reference number** - Makes payment tracking easier
3. **Double-check amounts** - Verify interest before submitting
4. **Keep references safe** - Save payment reference for your records
5. **Timing** - Complete the form promptly after receiving payment

---

## Need Help?

Contact your Finance Administrator or System Support if you need assistance.

**Support Information**:
- Email: [Support Email]
- Phone: [Support Number]
- Hours: [Support Hours]

---

## Additional Resources

📄 **Full Documentation**: FD_INTEREST_TRACKING_README.md
📊 **View Reports**: Finance > Reports > FD Interest Report
🔍 **Check Status**: Finance > FD Management > View FD Status

---

**Version 1.0 | Last Updated: 2026-06-24**

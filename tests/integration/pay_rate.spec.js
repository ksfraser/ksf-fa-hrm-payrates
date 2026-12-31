import { test, expect } from '@playwright/test';

test.describe('ksf_FA_HRM_PayRates Pay Rate Module', () => {
  test('should load pay rate list page', async ({ page }) => {
    await page.goto('/modules/ksf_FA_HRM_PayRates/pages/pay_rates.php');
    await expect(page.locator('h1, h2')).toContainText(/Pay Rate/i);
  });
});

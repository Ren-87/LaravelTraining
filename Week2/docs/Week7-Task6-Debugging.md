\# Week 7 - Task 06: Debugging Using Logs



\## Objective



Practice debugging by introducing a controlled bug, identifying the problem through structured logs, and fixing the issue.



\## Bug Introduced



A temporary bug was introduced in `SyncProductsJob.php`.



The product ID was changed from:



$product\['id']



to:



$product\['wrong\_id']



\## Debugging



The Sync Products Job was executed and the dedicated sync log was inspected.



The log showed:



Failed to sync product



error: Undefined array key "wrong\_id"



The same error appeared for all 20 products.



The final log summary showed:



synced: 0

skipped: 20

total: 20



\## Root Cause



The `ProductSanitizer` returns the product identifier using the `id` key.



The code was incorrectly trying to access a non-existent `wrong\_id` key.



\## Fix



The incorrect code:



\['id' => $product\['wrong\_id']]



was changed back to:



\['id' => $product\['id']]



\## Verification



The Sync Products Job was executed again after applying the fix.



The final log showed:



synced: 20

skipped: 0

total: 20



This confirmed that all 20 products were synchronized successfully.



\## Test Results



The complete Laravel test suite was executed successfully:



Tests: 43 passed (92 assertions)



\## Result



Task 06 was completed successfully by:



\- Introducing a controlled bug.

\- Detecting the issue using structured logs.

\- Identifying the root cause.

\- Fixing the bug.

\- Re-running the Sync Job.

\- Verifying successful synchronization.

\- Running the complete test suite.


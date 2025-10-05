# MadeCurious. SilverStripe tech test

Please do NOT fork this repo in github, you can clone it and push it up to a new repo on your account.

## Installation with ddev

Make sure you have ddev installed and it is updated https://ddev.readthedocs.io/en/latest/

- `cp -n .env.example .env` and set any values if needed (defaults should work for ddev)
- `ddev start`
- `ddev composer install`
- `ddev import-db --file=ss_tech_test.sql`
- `ddev sake dev/build flush=all`
- `ddev launch` or open [https://ss-tech-interview.ddev.site/](https://ss-tech-interview.ddev.site/)
- `ddev exec ./vendor/bin/phpunit` to run tests

## Instructions

This is a very minimal site with a single custom page type that allows a candidate to submit a form. 

We have a list of bugs and enhancements that the "partner" has asked for below, please complete these in order.
Please also document any assumptions you make along the way.

1. The form on the "Submit yourself" page isn't working. ✅

2. There should be some text from the CMS page which displays above the candidate form. ✅

3. The "please tell us why" field should validate there's at least 20 words but it currently seems to accept "Lorem ipsum dolor sit amet". ✅

4. Can we add the candidate's name to the thank you in the green popup when they submit the form? ✅

5. Can we move the interview candidates list from the bottom of the CMS sidebar further up, maybe just below files? ✅

6. We need to be able to change candidates from "Pending" to either "Approved" or "Declined". Could all 3 statuses also display in different lists or tabs within the interview candidates area e.g. first tab is only the "Pending" ones? ✅

7. We need the "Thank you... " message that displays after you submit the password reset form in /admin to be customisable in the CMS, as an HTML text field. -  Pending

## Jeoffy Solutions and Fix created

1. Setup .env base url from https://ss-tech.ddev.site to https://ss-tech-interview.ddev.site and this fixed the theme styling in local
2. My own preference usign SOLID principles guide folder structure by separation of concerns, and low coupling, more maintainable, scalable, and understandable code. Restructuring of the folder (from folders Model, Controller, Page) so it's easy to maintain by namespace and use of the template folder directory
3. to fix the Form that is not showing in InterviewCandidatePage.ss is that the InterviewCandidatePage class was not linked to the controller 
https://docs.silverstripe.org/en/6/developer_guides/controllers/introduction/. It mentioned that if you find that your controllers are in a different namespace (Restructured and modified the namespace) then you'll need to define the correct controller in the controller_name configuration property. 
4. Added the SSViewer - InterviewCandidatePage.ss inside the themes/simple/templates/SSTechInterview/{...}/Layout with the same directory in Class namespace 
5. Form fixed validation - https://share.vidyard.com/watch/3id1rDW2wiSckDgx2P91jW and replace strlen() with str_word_count() to count words instead of characters
6. Added name in the success message 
7. Fixed test with result - OK (2 tests, 2 assertions) - https://share.vidyard.com/watch/EkQVBUcKcRb4zjQ23ihVF7
8. Menu priority order of Interview Candidates in CMSMenu extension
9. Added Status (Pending, Approved, Declined) - https://share.vidyard.com/watch/eaDvqwjzoFAAfysKPCeL2U
10. Added tab set and tabs for each item and status using get()->filter() Demo https://share.vidyard.com/watch/V8u93Gn7zZ31phAvFBs2Jd
11. Added custom site config HTMLtext field for the thank you message in password change - https://share.vidyard.com/watch/xnDVEeULLxD1RgEcRqHcUy
12. Added Member extension to replace the Saved Member session message after the password change - ???? Pending and message  session  is NOT working yet ????


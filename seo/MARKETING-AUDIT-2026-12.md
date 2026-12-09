# Turning Point Homes: Marketing Audit (2026-12-09)

Goal: more sellers who **call** or **fill out the form**, from Google search, Google Maps and the website.

## Scorecard

| Area | Before | Now | Grade |
|---|---|---|---|
| Google Business Profile | 4.9★ / 39 reviews; no direct path to the form | "Appointment" button goes to the offer form; post with a "Book" button | A- |
| Website trust signals | Unnamed template testimonials, Google rating not shown | 4.9★ badge above every form, 6 real Google reviews, honest comparison table | A- |
| Lead form | Text keypad for phone, no autofill, wall of bold consent text | Phone keypad, autofill, readable consent, trust line, call option | A- |
| Click-to-call | Small header number only | Sticky Call/Text bar on phones, call links by every form and in the comparison | A |
| Local SEO | Independence-only, 2 city pages | 7 city pages + 3 situation pages + hub, metro-wide schema | B+ (needs time and links) |
| Speed (slow phone test) | 8–13s | 2.1–2.9s | B+ |
| **Measurement** | **None. No Analytics, Search Console, call or ad tracking** | **Still none** | **F (biggest gap)** |
| Paid search | None | None | n/a |
| Speed-to-lead follow-up | Unknown | Unknown | ? |

## What we changed today

1. **Google profile "Appointment links" button.** It goes to `/sell-your-house/` with a `utm_campaign=gbp-offer` tag. People on Google Search and Maps can now tap straight through to the form.
2. **Google post with a "Book" button** to the form (`utm_campaign=gbp-post`).
3. **Google rating badge** (★ 4.9 on Google · 39 reviews) above every lead form, linking to the reviews.
4. **Real seller reviews section** (6 on desktop, 3 on phones, "Read all 39"):
   - on Home, Sell, About and How It Works
   - 3 reviews on every city and situation page
5. **"Selling to Us vs. Listing With an Agent" table**, with form and call buttons, on Home, Sell and How It Works.
6. **"Prefer to talk? Call or text (816) 307-0725"** under every form.

## Recommendations, in priority order

### 1. Set up measurement (this week, free)
Right now there's no way to know how many visitors, calls or form leads come from Google, which pages work, or what a lead costs.
- **Google Search Console:** verify the site and submit `wp-sitemap.xml`. Shows which searches you appear for and your rankings.
- **Google Analytics 4:** create a property and send Claude the `G-XXXX` ID; the plugin can add it. Count a visit to `/thank-you/` as a lead.
- **Microsoft Clarity** (free): session recordings and heatmaps show where people stop filling the form.
- **Call tracking:** count tap-to-call clicks as GA4 events (Claude can add this with the GA4 ID). For real call counts by source, use a tracking number such as CallRail, or REsimpli's own numbers, on the website only. Keep (816) 307-0725 on Google so your NAP stays consistent.

### 2. Google Business Profile (the #1 lead source for local sellers)
- **Reviews:** ask every closed seller. Send the direct review link by text right after closing: https://search.google.com/local/writereview?placeid=ChIJJxnb004bwYcRjatdrw-QseI
- **Review policy risk:** several reviews come from family members (same last name) and from investor/buyer partners. Google's policy prohibits conflict-of-interest reviews, and Google can remove them or penalize the profile. Don't solicit more of those. Focus on sellers.
- **Post weekly:** a recent purchase (photo plus city), a seller tip, or "we just bought in Olathe". Use the "Book" button to the form. Leave phone numbers out of post text; Google rejects them.
- **Add photos monthly:** houses you bought (before/after), you and the team, closings (with permission). Profiles with recent photos get more calls.
- **Services:** list them (sell as-is, inherited/probate houses, foreclosure help, rentals with tenants, land) with short descriptions.
- **Q&A:** seed 3–5 common questions with honest answers ("Do you charge fees?", "Do you buy in Kansas?").
- **Service areas:** swap them by hand to the full metro. The list is in `AUDIT-2026-12.md`.

### 3. Paid search ("fill out the form right from Google")
- **Google Ads with a lead form asset:** sellers fill in name, phone and address inside the Google ad without visiting your site. Leads go through Zapier to your Sheet or REsimpli. Start with an exact/phrase keyword list:
  - sell my house fast kansas city
  - we buy houses kansas city
  - cash for houses
  - city variations
  - situation variations (inherited, foreclosure, as-is)

  Budget test: $1,000–$1,500/month for 60 days. Track cost per lead and per contract. Expect higher costs per lead than in other industries: "we buy houses" keywords are competitive.
- **Google Local Services Ads** aren't available for real estate investors; they're for agents. Not an option.
- **Facebook/Instagram lead ads** for inherited/probate and tired-landlord audiences are a common second channel.

### 4. Website conversion: next tests
- **Two-step form:** step 1 asks only for address and phone. Step 2 asks name, email and reason. Shorter first steps usually raise completions. It needs an Elementor form change; test it on the Sell page first.
- **Make "Reason for selling" optional.** It's a required free-text box, the slowest field on mobile.
- **Short video (60–90 seconds) of Nick:** who you are, how it works, "we'll tell you honestly if listing is better." Put it on Home and Sell. Investor-site providers report video lifts conversions.
- **Testimonials: done.** The Home and Sell sliders held template text ("Tammy Jo", "Keisha Worthington, St. Charles MO", "Milton Cox": none on Google) plus non-seller reviews (a storage customer, a family member, an investor partner). Both sliders now show real Google reviews from home sellers.
- **Recent purchases gallery:** 6–12 real KC houses you bought (city, situation, days to close). Proof beats claims.
- **Headline:** "Sell Your House Fast in Kansas City, As-Is, for Cash" (benefit and city) vs. the current "We Buy Houses In Kansas City Metro Areas…". A/B test once GA4 is live.
- **"100% Satisfaction Guaranteed" stat:** make sure you can back it up, or replace it with something factual ("39 five-star Google reviews").

### 5. SEO: next 90 days
- **Citations (NAP):** claim and match the same name, address, phone and website on Bing Places, Apple Business Connect, Yelp, BBB, Facebook, Nextdoor, Angi and the KC Chamber.
- **Links:** local sponsorships, KC real estate investor clubs, title companies and probate attorneys you work with (a "preferred partners" page).
- **Content:** one page per month answering real seller questions:
  - "How probate works in Jackson County"
  - "Selling a house with code violations in KC"
  - "Selling a rental with tenants in Kansas"
- **City pages:** add a real local purchase story to each over time. Unique local proof keeps them from looking templated.

### 6. Speed-to-lead and follow-up (where most deals are won or lost)
- Call new web leads within 5 minutes during business hours. Auto-text instantly from REsimpli ("Hi {name}, this is Nick with Turning Point Homes, got your info on {address}…").
- 6–12 month nurture drip for "not ready yet" sellers.

## Other audits worth doing
1. **Analytics/tracking audit:** after GA4 and Search Console are live, confirm every lead, call and form is counted by source.
2. **Competitor audit:** look at the top 5 Google Maps and organic results for "we buy houses kansas city" and "sell my house fast kansas city". Compare their reviews, pages, offers and ads.
3. **Citation/NAP audit:** check every directory listing for an old address or old name ("Turning Point Investments").
4. **Review audit:** review velocity vs. competitors, reply to every review, and assess the policy risk above.
5. **Lead-to-deal funnel audit in REsimpli:** leads → contacts → appointments → offers → contracts, by source, to find the leak.
6. **Security audit:** the WordPress admin "Hique" belongs to the Fiverr designer. Create your own admin, then remove theirs or change its password. Update plugins after a backup.
7. **Accessibility audit:** color contrast, form labels and keyboard use. It helps everyone and slightly helps SEO.
8. **Legal/compliance:** SMS consent wording (done), TCPA rules for calling and texting leads, and Privacy Policy and Terms that match how leads are shared with REsimpli/Zapier.

## Sources
- Carrot, *Website not getting real estate leads?* https://carrot.com/blog/website-not-getting-real-estate-leads/
- Carrot, *High-converting real estate website* https://carrot.com/blog/high-converting-real-estate-website/
- Carrot, video and conversion: https://carrot.com/search/conversion
- BiggerPockets, *What makes a motivated seller landing page convert*: https://www.biggerpockets.com/member-blogs/14952/107038-what-makes-a-motivated-seller-landing-page-convert
- BiggerPockets, *Your website is probably costing you deals*: https://www.biggerpockets.com/posts/7267219
- G2, *Real estate landing pages*: https://learn.g2.com/real-estate-landing-pages
- Google Ads Help, *Export leads automatically using Zapier*: https://support.google.com/google-ads/answer/11351975
- Zapier, *Google lead forms*: https://zapier.com/blog/google-lead-forms

/**
 * Public business details shown on the website.
 *
 * Anything set to null is not known yet and is shown as "to be published" instead of
 * a made-up value. Fill these in before launch; nothing else needs to change.
 */
export const site = {
  name: "CareGiver",
  /** Absolute origin used for canonical links, hreflang and the sitemap. */
  url: (process.env.SITE_URL ?? "http://localhost:3000").replace(/\/$/, ""),
  contact: {
    email: null as string | null, // e.g. "hello@your-domain.com.bd"
    phone: null as string | null, // e.g. "+880 1X XX XX XX XX"
    whatsapp: null as string | null,
    address: null as { en: string; bn: string } | null,
    hours: { en: "Sunday to Thursday, 10 am to 6 pm (Bangladesh time)", bn: "রবি থেকে বৃহস্পতিবার, সকাল ১০টা থেকে সন্ধ্যা ৬টা (বাংলাদেশ সময়)" },
  },
  /** BMET recruiting licence (RL) number of the agency that handles overseas placements. */
  recruitingLicence: null as string | null,
  /** Set when the Android app is live on Google Play. */
  playStoreUrl: null as string | null,
};

/** Public pages, in the order used by the sitemap and the footer. */
export const publicPaths = ["", "/caregivers", "/employers", "/home-care", "/courses", "/verify", "/about", "/contact"] as const;

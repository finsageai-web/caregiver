import Link from "next/link";

// Rendered without the page's language, so it speaks both.
export default function NotFound() {
  return (
    <div className="mx-auto max-w-xl px-5 py-24 text-center">
      <p aria-hidden="true" className="text-6xl font-semibold text-brand-300">404</p>
      <h1 className="mt-4 text-2xl font-semibold">
        <span lang="bn">পাতাটি পাওয়া যায়নি</span> · Page not found
      </h1>
      <p className="mt-8 flex flex-wrap justify-center gap-3">
        <Link href="/bn" lang="bn" className="inline-flex min-h-12 items-center rounded-xl bg-brand-700 px-5 font-semibold text-white hover:bg-brand-800">
          হোম পেজে যান
        </Link>
        <Link href="/en" className="inline-flex min-h-12 items-center rounded-xl border border-stone-300 bg-white px-5 font-semibold hover:border-stone-500">
          Go to the home page
        </Link>
      </p>
    </div>
  );
}

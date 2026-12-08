import Link from "next/link";

export default function NotFound() {
  return (
    <div className="mx-auto max-w-xl px-4 py-24 text-center">
      <h1 className="text-2xl font-semibold">Page not found · পাতাটি পাওয়া যায়নি</h1>
      <Link href="/" className="mt-6 inline-block text-brand-700 hover:underline">
        Home · হোম
      </Link>
    </div>
  );
}

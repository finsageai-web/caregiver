const dots = ["bg-emerald-600", "bg-amber-500", "bg-red-600"];

export function VerifyHelp({ how }: { how: { title: string; items: { title: string; body: string }[] } }) {
  return (
    <aside aria-labelledby="verify-how" className="self-start rounded-2xl border border-stone-200 bg-white p-7">
      <h2 id="verify-how" className="text-lg font-semibold">
        {how.title}
      </h2>
      <ul className="mt-5 space-y-4">
        {how.items.map((item, i) => (
          <li key={item.title} className="flex gap-3">
            <span aria-hidden="true" className={`mt-2 h-2.5 w-2.5 shrink-0 rounded-full ${dots[i]}`} />
            <div>
              <h3 className="font-semibold">{item.title}</h3>
              <p className="mt-0.5 leading-relaxed text-stone-600">{item.body}</p>
            </div>
          </li>
        ))}
      </ul>
    </aside>
  );
}

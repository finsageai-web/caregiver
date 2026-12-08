import { describe, expect, it } from "vitest";
import { matchLocale } from "./config";
import bn from "./dictionaries/bn.json";
import en from "./dictionaries/en.json";

describe("matchLocale", () => {
  it("defaults to Bangla", () => {
    expect(matchLocale(null)).toBe("bn");
    expect(matchLocale("fr-FR,fr;q=0.9")).toBe("bn");
  });
  it("picks the highest ranked supported language", () => {
    expect(matchLocale("en-US,en;q=0.9")).toBe("en");
    expect(matchLocale("ja;q=0.9,en;q=0.5,bn;q=0.8")).toBe("bn");
    expect(matchLocale("bn-BD")).toBe("bn");
  });
});

describe("dictionaries", () => {
  const keys = (o: unknown, prefix = ""): string[] =>
    o && typeof o === "object" && !Array.isArray(o)
      ? Object.entries(o).flatMap(([k, v]) => keys(v, `${prefix}${k}.`))
      : [prefix.slice(0, -1)];

  it("have the same keys in Bangla and English", () => {
    expect(keys(bn).sort()).toEqual(keys(en).sort());
  });

  it("have lists of the same length in both languages", () => {
    const shape = (o: unknown): unknown =>
      Array.isArray(o)
        ? o.map(shape)
        : o && typeof o === "object"
          ? Object.fromEntries(Object.entries(o).map(([k, v]) => [k, shape(v)]))
          : typeof o;
    expect(shape(bn)).toEqual(shape(en));
  });
});

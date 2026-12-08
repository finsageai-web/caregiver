import { describe, expect, it } from "vitest";
import { CERTIFICATE_CODE, money, normalizeCode, num, t } from "./format";

describe("format", () => {
  it("fills placeholders", () => {
    expect(t("{n} hours", { n: 12 })).toBe("12 hours");
    expect(t("{missing}")).toBe("{missing}");
  });

  it("shows Bangla digits in Bangla", () => {
    expect(num(2027, "bn")).toBe("২০২৭");
    expect(num(2027, "en")).toBe("2027");
  });

  it("formats poisha as taka", () => {
    expect(money(150000, "BDT", "en")).toContain("1,500");
  });

  it("accepts only real certificate codes", () => {
    expect(CERTIFICATE_CODE.test(normalizeCode(" cg-7kq2-m8xp "))).toBe(true);
    expect(CERTIFICATE_CODE.test("CG-OOOO-IIII")).toBe(false); // O and I are never used
    expect(CERTIFICATE_CODE.test("CG-1234-5678")).toBe(false); // nor 0 and 1
  });
});

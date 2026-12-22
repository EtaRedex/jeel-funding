"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";

export default function RegisterPage() {
  const router = useRouter();
  const [error, setError] = useState("");
  function submit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const first = String(form.get("first") || "").trim();
    const email = String(form.get("email") || "");
    const password = String(form.get("password") || "");
    if (!first || password.length < 4) {
      setError("Add your name and a password of at least four characters.");
      return;
    }
    localStorage.setItem("aljeel-user", JSON.stringify({ name: first, email }));
    router.push("/dashboard");
  }
  return (
    <main className="auth-page">
      <div className="auth-art">
        <span className="eyebrow">Aljeel Fund</span>
        <h1>Create an account.</h1>
        <p>Save campaigns you support or add a project of your own.</p>
      </div>
      <form className="auth-card" onSubmit={submit}>
        <span className="eyebrow">Your place at Aljeel</span>
        <h2>Join the community</h2>
        <label className="field-label">
          Your name
          <input name="first" required placeholder="How should we call you?" />
        </label>
        <label className="field-label">
          Email
          <input
            name="email"
            required
            type="email"
            placeholder="you@example.com"
          />
        </label>
        <label className="field-label">
          I want to
          <select name="role">
            <option>Support community projects</option>
            <option>Start a project</option>
            <option>Both</option>
          </select>
        </label>
        <label className="field-label">
          Create a password
          <input
            name="password"
            minLength={4}
            required
            type="password"
            placeholder="At least 4 characters"
          />
        </label>
        {error && <p className="form-error">{error}</p>}
        <button className="button button-primary full-width">
          Create account
        </button>
        <p className="auth-hint">
          Frontend demo only. Your profile stays in this browser.
        </p>
        <p className="auth-switch">
          Already with us? <Link href="/connexion">Sign in</Link>
        </p>
      </form>
    </main>
  );
}

import { initialProjects, Project } from "@/lib/mock-data";

const PROJECTS_KEY = "aljeel-projects";
const CONTRIBUTIONS_KEY = "aljeel-contributions";

export function getProjects(): Project[] {
  if (typeof window === "undefined") return initialProjects;
  try {
    const saved = localStorage.getItem(PROJECTS_KEY);
    return saved ? JSON.parse(saved) : initialProjects;
  } catch {
    return initialProjects;
  }
}

export function saveProjects(projects: Project[]) {
  localStorage.setItem(PROJECTS_KEY, JSON.stringify(projects));
  window.dispatchEvent(new Event("aljeel-data-change"));
}

export function recordContribution(record: object) {
  const existing = JSON.parse(localStorage.getItem(CONTRIBUTIONS_KEY) || "[]");
  localStorage.setItem(
    CONTRIBUTIONS_KEY,
    JSON.stringify([record, ...existing]),
  );
}

export function getContributions(): any[] {
  if (typeof window === "undefined") return [];
  try {
    return JSON.parse(localStorage.getItem(CONTRIBUTIONS_KEY) || "[]");
  } catch {
    return [];
  }
}

import register, { Component } from "../component";
import toast from "../toast";

export default class PermaLink extends Component<HTMLAnchorElement> {
  static hydrate(container: HTMLElement) {
    register(
      "PermaLink",
      container.querySelectorAll<HTMLAnchorElement>(".permalink"),
      this,
    );
  }

  constructor(element: HTMLAnchorElement) {
    super(element);

    // Make BBCode code blocks selectable when clicked
    element.addEventListener("click", () => this.onClick());
  }

  onClick() {
    const href = this.element.href;

    if (!href) {
      return;
    }

    navigator.clipboard.writeText(href);
    toast.success("Link to this post copied to clipboard!");
  }
}

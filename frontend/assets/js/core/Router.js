export class Router {
  constructor({ routes, defaultRoute = 'dashboard', onNavigate }) {
    this.routes = new Set(routes);
    this.defaultRoute = defaultRoute;
    this.onNavigate = onNavigate;
    this.currentRoute = null;

    this.handleLocationChange = this.handleLocationChange.bind(this);
  }

  start() {
    window.addEventListener('hashchange', this.handleLocationChange);
    window.addEventListener('popstate', this.handleLocationChange);
    this.handleLocationChange();
  }

  navigate(route, { replace = false } = {}) {
    const nextRoute = this.routes.has(route) ? route : this.defaultRoute;
    const nextUrl = `#${nextRoute}`;

    if (location.hash !== nextUrl) {
      if (replace) {
        history.replaceState(null, '', nextUrl);
      } else {
        history.pushState(null, '', nextUrl);
      }
    }

    this.showRoute(nextRoute);
  }

  handleLocationChange() {
    const requestedRoute = location.hash.replace(/^#/, '');
    const nextRoute = this.routes.has(requestedRoute)
      ? requestedRoute
      : this.defaultRoute;

    if (requestedRoute !== nextRoute) {
      history.replaceState(null, '', `#${nextRoute}`);
    }

    this.showRoute(nextRoute);
  }

  showRoute(route) {
    if (this.currentRoute === route) return;

    this.currentRoute = route;
    this.onNavigate(route);
  }
}

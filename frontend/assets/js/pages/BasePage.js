export class BasePage {
  constructor(store) {
    this.store = store;
  }

  render() {
    throw new Error('Each page must implement render().');
  }
}

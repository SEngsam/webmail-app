const Ziggy = {"url":"http:\/\/localhost","port":null,"defaults":{},"routes":{"mail.login":{"uri":"mail\/login","methods":["GET","HEAD"]},"mail.login.post":{"uri":"mail\/login","methods":["POST"]},"mail.logout":{"uri":"mail\/logout","methods":["POST"]},"storage.local":{"uri":"storage\/{path}","methods":["GET","HEAD"],"wheres":{"path":".*"},"parameters":["path"]}}};
if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') {
  Object.assign(Ziggy.routes, window.Ziggy.routes);
}
export { Ziggy };

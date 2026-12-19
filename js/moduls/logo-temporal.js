const configuracionLogos = {
  principal: {
    fechaInicio: "2026-12-01",
    fechaFin: "2026-12-31",
    logoNormal: "assets/img/content/logo/Logo_header/superarse_gris.png",
    logoTemporal: "assets/img/content/logo/Logo_header/Logo_Superarse_Navidad.png",
  },
  footer: {
    fechaInicio: "2026-12-01",
    fechaFin: "2026-12-31",
    logoNormal: "assets/img/content/logo/Logo_footer/logo_blanco.png",
    logoTemporal: "assets/img/content/logo/Logo_footer/logo_footer.png",
  },
};

function obtenerLogo(configuracion) {
  const fechaActual = new Date();
  const fechaActualIso = [
    fechaActual.getFullYear(),
    String(fechaActual.getMonth() + 1).padStart(2, "0"),
    String(fechaActual.getDate()).padStart(2, "0"),
  ].join("-");
  const logoTemporalActivo =
    fechaActualIso >= configuracion.fechaInicio &&
    fechaActualIso <= configuracion.fechaFin;
  const rutaLogo = logoTemporalActivo
    ? configuracion.logoTemporal
    : configuracion.logoNormal;

  return APP.asset(rutaLogo);
}

function obtenerLogoPrincipal() {
  return obtenerLogo(configuracionLogos.principal);
}

function obtenerLogoFooter() {
  return obtenerLogo(configuracionLogos.footer);
}

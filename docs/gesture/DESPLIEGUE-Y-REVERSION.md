# Publicación y reversión · ejecutar solo tras confirmación final

**Este procedimiento no se ha ejecutado. No hacer push a main/master, merge ni workflow_dispatch hasta que Josico confirme la revisión final.** No crear disparadores nuevos ni modificar el workflow existente.

## Preparación ya realizada

Base remota al clonar: `e456b3aa77a260c8537ecd3d6f31eb1584a567f7`, main. Rama local: `feature/gesture-web-integration`. El build aprobado ya está en `app/gesture/experiencias/`; no es necesario npm en el VPS. Verificación de los 18 archivos conservados en BUILD-APROBADO.json y de la adaptación visual autorizada (HTML/CSS y regreso) en CAPA-VISUAL.json. Las reglas permanecen intactas. PHP directo y mismo Dockerfile/compose de producción. No dependencias del sitio nuevas.

El workflow `.github/workflows/deploy.yml` se dispara con push a main/master o manualmente. Accede mediante secretos de GitHub al VPS, hace fetch/checkout/pull en `/opt/containers/josicovila-es/repo` y ejecuta:

```sh
DOCKER_BUILDKIT=0 docker compose -f docker-compose.prod.yml up -d --build
docker compose -f docker-compose.prod.yml ps
```

Ese compose declara únicamente el servicio web de josicovila.es, proyecto `josicovila-es`, contenedor `josicovila-es-web`, red proxy existente y los volúmenes de medios existentes. No se modifican. No utilizar compose down, prune, borrado de datos ni otros stacks. No ejecutar el compose de revisión en el VPS.

## Tras recibir la autorización

1. Comprobar `git status`, rama y `git ls-remote origin refs/heads/main`. Si main avanzó desde la base, integrar sus cambios en una rama local, resolver sin sobrescribir trabajo y repetir las pruebas afectadas. No forzar push.
2. Registrar el SHA remoto previo como punto de recuperación y preservar la revisión de integración. Confirmar que el diff incluye solo los archivos revisados y que las pruebas siguen pasando.
3. Publicar la rama de revisión para revisión/PR si se desea, sin asumir que una nueva configuración remota de CI sea inocua: volver a inspeccionar los workflows actuales antes. No activar auto-merge.
4. Con autorización válida para producción, incorporar la integración mediante un commit identificable en main (squash o merge según la práctica acordada). Ese push activará el autodeploy habitual. No hacer push a master ni disparar manualmente una segunda ejecución innecesaria.
5. Esperar la ejecución de GitHub Actions y comprobar éxito. La construcción/recreación del contenedor web puede producir una breve interrupción de josicovila.es; no afecta deliberadamente a otros servicios.
6. Comprobar HTTPS en `/gesture/`, `/gesture/experiencias/`, ambas entradas y `/laboratorio-de-apps/`; modelo y WASM (MIME), cabeceras CSP/Permissions-Policy/caché, licencias, consola y solicitudes de red. Repetir permiso/stop, una ronda de cada modo, escritorio y móvil. Revisar también blog, Obras y Mundo 3D sin modificar sus medios.
7. Registrar resultado, SHA desplegado y prueba física en ESTADO.md. No anunciar publicación hasta comprobar la URL real.

## Reversión preferida

Si falla la publicación, revertir únicamente el commit de integración en main, conservando cualquier cambio ajeno posterior. Para un commit squash ordinario:

```sh
git revert <SHA_DEL_COMMIT_DE_INTEGRACION>
# revisar el diff y confirmar el commit de reversión
git push origin main
```

Si se integró mediante un merge commit, revisar primero sus padres y usar `git revert -m 1 <SHA_DEL_MERGE>` solo cuando el primer padre sea realmente el main previo. No usar reset --hard ni force-push. El push de reversión ejecuta el mismo despliegue y devuelve catálogo, sitemap y archivos de Gesture al estado anterior sin tocar volúmenes.

Si GitHub Actions no estuviera disponible y Josico autorizase la recuperación directa, un operador con SSH autorizado podría desplegar la revisión anterior exclusivamente en ese repositorio y con el compose de josicovila.es. Comprobar primero que el árbol del VPS esté limpio y conservar diferencias locales; no sobreescribirlas. No se han extraído secretos SSH ni probado acceso de escritura al VPS en esta fase.

Después de revertir, comprobar las rutas previas y que el laboratorio ya no anuncia una experiencia indisponible. Las pestañas que conservaran archivos del despliegue retirado pueden necesitar recarga; no cambiar la caché global de otros sitios para resolverlo.

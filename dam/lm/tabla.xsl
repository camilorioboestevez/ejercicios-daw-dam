<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" indent="yes"/>

  <!-- Plantilla de la raíz: genera la página y la tabla -->
  <xsl:template match="/biblioteca">
    <html>
      <head><title><xsl:value-of select="@nombre"/></title></head>
      <body>
        <h1><xsl:value-of select="@nombre"/></h1>
        <table border="1">
          <tr><th>Título</th><th>Autores</th><th>Año</th><th>Precio</th></tr>
          <xsl:apply-templates select="libro"/>
        </table>
      </body>
    </html>
  </xsl:template>

  <!-- Una fila por libro -->
  <xsl:template match="libro">
    <tr>
      <td><xsl:value-of select="titulo"/></td>
      <td>
        <xsl:for-each select="autor">
          <xsl:value-of select="."/>
          <xsl:if test="position() != last()">, </xsl:if>
        </xsl:for-each>
      </td>
      <td><xsl:value-of select="anio"/></td>
      <td><xsl:value-of select="precio"/> €</td>
    </tr>
  </xsl:template>
</xsl:stylesheet>

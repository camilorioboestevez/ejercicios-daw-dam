<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" indent="yes"/>

  <xsl:template match="/biblioteca">
    <h2>Libros ordenados por precio</h2>
    <ul>
      <!-- sort ordena los libros antes de recorrerlos -->
      <xsl:for-each select="libro">
        <xsl:sort select="precio" data-type="number" order="ascending"/>
        <li>
          <xsl:value-of select="titulo"/> (<xsl:value-of select="precio"/> €):
          <xsl:choose>
            <xsl:when test="@prestado = 'si'">prestado</xsl:when>
            <xsl:otherwise>disponible</xsl:otherwise>
          </xsl:choose>
          <xsl:if test="precio &gt; 30"> · precio alto</xsl:if>
        </li>
      </xsl:for-each>
    </ul>
    <p>Total de libros: <xsl:value-of select="count(libro)"/></p>
  </xsl:template>
</xsl:stylesheet>

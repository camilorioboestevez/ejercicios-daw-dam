<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="text" encoding="UTF-8"/>
  <xsl:template match="/biblioteca">
    <xsl:text>[&#10;</xsl:text>
    <xsl:for-each select="libro[@genero='informatica']">
      <xsl:text>  {"id": "</xsl:text><xsl:value-of select="@id"/>
      <xsl:text>", "titulo": "</xsl:text><xsl:value-of select="titulo"/>
      <xsl:text>", "paginas": </xsl:text><xsl:value-of select="paginas"/>
      <xsl:text>}</xsl:text>
      <xsl:if test="position() != last()">,</xsl:if>
      <xsl:text>&#10;</xsl:text>
    </xsl:for-each>
    <xsl:text>]&#10;</xsl:text>
  </xsl:template>
</xsl:stylesheet>

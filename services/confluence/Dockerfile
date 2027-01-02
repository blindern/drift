FROM atlassian/confluence:10.2.23@sha256:7f80f930622ee641d641b9dc4c4117d93f70cc0d5fdfd415684e51fead642eb2

USER root

# renovate: datasource=github-releases depName=open-telemetry/opentelemetry-java-instrumentation
ENV OTEL_JAVAAGENT_VERSION=v2.34.0

RUN curl -Ls "https://github.com/open-telemetry/opentelemetry-java-instrumentation/releases/download/${OTEL_JAVAAGENT_VERSION}/opentelemetry-javaagent.jar" \
      -o /opt/opentelemetry-javaagent.jar

# renovate: datasource=maven depName=com.mysql:mysql-connector-j
ENV MYSQL_CONNECTOR_VERSION=8.4.0

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
      xmlstarlet \
    ; \
    rm -rf /var/lib/apt/lists/*; \
    curl -Ls "https://dev.mysql.com/get/Downloads/Connector-J/mysql-connector-j-${MYSQL_CONNECTOR_VERSION}.tar.gz" \
      | tar -xz --directory "${CONFLUENCE_INSTALL_DIR}/confluence/WEB-INF/lib" \
            --strip-components=1 \
            --no-same-owner \
            "mysql-connector-j-${MYSQL_CONNECTOR_VERSION}/mysql-connector-j-${MYSQL_CONNECTOR_VERSION}.jar"

# Turn off autowatch by default, so editing a page doesn't subscribe you to emails about it.
# There is no setting for it (https://jira.atlassian.com/browse/CONFSERVER-22070), so rename
# its key in the class with the hardcoded defaults: without a default, Confluence uses false.
# The new name must have the same length. WEB-INF/classes takes precedence over the jar.
RUN --mount=type=bind,source=AutowatchCheck.java,target=/tmp/AutowatchCheck.java \
    set -eux; \
    cd "${CONFLUENCE_INSTALL_DIR}/confluence/WEB-INF/classes"; \
    class=com/atlassian/confluence/impl/user/preferences/UserPreferenceDefaults.class; \
    jar xf ../lib/com.atlassian.confluence.confluence-[0-9]*.jar "$class"; \
    LC_ALL=C sed -i 's/confluence.prefs.watch.my.own.content/confluence.prefs.watch.my.own.removed/' "$class"; \
    java -cp ".:../lib/*" /tmp/AutowatchCheck.java

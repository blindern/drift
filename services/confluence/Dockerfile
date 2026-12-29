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

# set autowatch to false
#   see https://jira.atlassian.com/browse/CONF-22070
# also set server settings to match our use
# (Disabled as I've found no way of doing this in Confluence 10)
# RUN set -x && \
#     mkdir /tmp/conf && \
#     cp /opt/atlassian/confluence/confluence/WEB-INF/lib/com.atlassian.confluence.confluence-9.*.jar /tmp/conf/confluence.jar && \
#     cd /tmp/conf && \
#     jar xf confluence.jar && \
#     sed -i '/confluence.prefs.watch.my.own.content/{N;s/\(.*\n.*\)true/\1false/}' preferences-default.xml && \
#     cp -p preferences-default.xml /opt/atlassian/confluence/confluence/WEB-INF/classes/ && \
#     rm -rf /tmp/conf

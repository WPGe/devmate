FROM golang:1.25

ARG USER_ID
ARG GROUP_ID

# Создаём юзера с твоими UID/GID
RUN groupadd -g ${GROUP_ID} appgroup && \
    useradd -m -u ${USER_ID} -g ${GROUP_ID} appuser

RUN apt-get update && apt-get install -y protobuf-compiler unzip

RUN go install google.golang.org/protobuf/cmd/protoc-gen-go@latest && \
    go install google.golang.org/grpc/cmd/protoc-gen-go-grpc@latest

ENV PATH="/go/bin:${PATH}"

USER appuser

WORKDIR /go-client

CMD ["bash"]
